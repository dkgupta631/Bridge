<?php
require __DIR__ . '/../header.php';

if (!$rev_his_cont_rep) {
    header('Location: ' . WEB_URL . 'dashboard.php?ad=acd');
    exit;
}

$financeRevenueCanAdd = $_SESSION['login_type'] == 5;
$financeRevenueCanEdit = $_SESSION['login_type'] == 5;
$financeRevenueCanDelete = $_SESSION['login_type'] == 5;
if ($_SESSION['login_type'] != 5) {
    $financeRevenuePrivilege = mysql_query("SELECT p.`add`, p.`edit`, p.`delete` FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int) $_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report History' LIMIT 1", $link);
    if ($financeRevenuePrivilege && ($financeRevenuePrivilegeRow = mysql_fetch_assoc($financeRevenuePrivilege))) {
        $financeRevenueCanAdd = $financeRevenuePrivilegeRow['add'] == 1;
        $financeRevenueCanEdit = $financeRevenuePrivilegeRow['edit'] == 1;
        $financeRevenueCanDelete = $financeRevenuePrivilegeRow['delete'] == 1;
    }
}

$financeRevenueTableReady = mysql_query("CREATE TABLE IF NOT EXISTS finance_revenue_entries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    adjustment_date DATE NOT NULL,
    contract_id INT NOT NULL,
    contract_reference VARCHAR(100) NOT NULL,
    complex VARCHAR(200) NOT NULL DEFAULT '',
    subdivision VARCHAR(200) NOT NULL DEFAULT '',
    unit VARCHAR(200) NOT NULL DEFAULT '',
    description1 TEXT NOT NULL,
    description2 TEXT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Active',
    revenue DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY finance_revenue_date (adjustment_date),
    KEY finance_revenue_contract (contract_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8", $link);

function financeRevenueEscape($value)
{
    global $link;
    return mysql_real_escape_string((string) $value, $link);
}

function financeRevenueText($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (!isset($_SESSION['finance_revenue_csrf'])) {
    $_SESSION['finance_revenue_csrf'] = md5(uniqid((string) mt_rand(), true));
}

$financeRevenueMessage = '';
$financeRevenueMessageType = 'success';
if (!$financeRevenueTableReady) {
    $financeRevenueMessage = 'Finance Revenue entries could not be initialized. Please contact the system administrator.';
    $financeRevenueMessageType = 'danger';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
    if (!hash_equals($_SESSION['finance_revenue_csrf'], $token)) {
        $financeRevenueMessage = 'Your session has expired. Refresh the page and try again.';
        $financeRevenueMessageType = 'danger';
    } else {
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        $entryId = isset($_POST['entry_id']) ? (int) $_POST['entry_id'] : 0;

        if ($action === 'delete') {
            if (!$financeRevenueCanDelete) {
                $financeRevenueMessage = 'You do not have permission to delete entries.';
                $financeRevenueMessageType = 'danger';
            } elseif ($entryId < 1 || !mysql_query("DELETE FROM finance_revenue_entries WHERE id = '" . $entryId . "'", $link)) {
                $financeRevenueMessage = 'The entry could not be deleted.';
                $financeRevenueMessageType = 'danger';
            } else {
                header('Location: ' . WEB_URL . 'new_reports/finance_revenue_report.php?message=deleted');
                exit;
            }
        } elseif ($action === 'save') {
            $isEdit = $entryId > 0;
            $allowed = $isEdit ? $financeRevenueCanEdit : $financeRevenueCanAdd;
            if (!$allowed) {
                $financeRevenueMessage = 'You do not have permission to save entries.';
                $financeRevenueMessageType = 'danger';
            } else {
                $adjustmentDate = isset($_POST['adjustment_date']) ? trim($_POST['adjustment_date']) : '';
                $contractId = isset($_POST['contract_id']) ? (int) $_POST['contract_id'] : 0;
                $description1 = isset($_POST['description1']) ? trim($_POST['description1']) : '';
                $description2 = isset($_POST['description2']) ? trim($_POST['description2']) : '';
                $status = isset($_POST['status']) && $_POST['status'] === 'Inactive' ? 'Inactive' : 'Active';
                $revenueInput = isset($_POST['revenue']) ? trim($_POST['revenue']) : '';
                $parsedDate = DateTime::createFromFormat('!Y-m-d', $adjustmentDate);
                $validDate = $parsedDate && $parsedDate->format('Y-m-d') === $adjustmentDate;
                $validRevenue = $revenueInput !== '' && preg_match('/^[+-]?(?:\d+(?:\.\d{1,2})?|\.\d{1,2})$/', $revenueInput) && is_numeric($revenueInput);
                $contractResult = $contractId > 0 ? mysql_query("SELECT c.contract_id, c.contreact_ref_no, b.name AS complex, f.floor_no AS subdivision, u.unit_no AS unit FROM tbl_contract c LEFT JOIN tbl_checklist_history ch ON ch.checlist_his_id = c.contract_booking_id LEFT JOIN tbl_add_unit u ON u.uid = IF(ch.history_unit > 0, ch.history_unit, c.contract_entity_id) LEFT JOIN tbl_building_floor bf ON bf.building_floor_id = u.building_floor_id LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id LEFT JOIN tbl_add_building_info b ON b.bldid = u.building_id WHERE c.contract_id = '" . $contractId . "' AND c.contreact_ref_no <> '' LIMIT 1", $link) : false;
                $contract = $contractResult ? mysql_fetch_assoc($contractResult) : false;

                if (!$validDate || !$contract || $description1 === '' || !$validRevenue) {
                    $financeRevenueMessage = 'Enter a valid date, contract, Description 1, and revenue amount.';
                    $financeRevenueMessageType = 'danger';
                } elseif (abs((float) $revenueInput) > 9999999999999.99) {
                    $financeRevenueMessage = 'Revenue must fit within 13 digits and 2 decimal places.';
                    $financeRevenueMessageType = 'danger';
                } else {
                    $values = "adjustment_date = '" . financeRevenueEscape($adjustmentDate) . "', contract_id = '" . $contractId . "', contract_reference = '" . financeRevenueEscape($contract['contreact_ref_no']) . "', complex = '" . financeRevenueEscape($contract['complex']) . "', subdivision = '" . financeRevenueEscape($contract['subdivision']) . "', unit = '" . financeRevenueEscape($contract['unit']) . "', description1 = '" . financeRevenueEscape($description1) . "', description2 = '" . financeRevenueEscape($description2) . "', status = '" . financeRevenueEscape($status) . "', revenue = '" . financeRevenueEscape(number_format((float) $revenueInput, 2, '.', '')) . "'";
                    $query = $isEdit
                        ? mysql_query("UPDATE finance_revenue_entries SET " . $values . " WHERE id = '" . $entryId . "'", $link)
                        : mysql_query("INSERT INTO finance_revenue_entries SET " . $values, $link);
                    if ($query) {
                        header('Location: ' . WEB_URL . 'new_reports/finance_revenue_report.php?message=' . ($isEdit ? 'updated' : 'added'));
                        exit;
                    }
                    $financeRevenueMessage = 'The entry could not be saved. Please check the values and try again.';
                    $financeRevenueMessageType = 'danger';
                }
            }
        }
    }
}

if (isset($_GET['message'])) {
    $messageMap = array('added' => 'Finance revenue entry added.', 'updated' => 'Finance revenue entry updated.', 'deleted' => 'Finance revenue entry deleted.');
    if (isset($messageMap[$_GET['message']])) {
        $financeRevenueMessage = $messageMap[$_GET['message']];
    }
}

$editingEntry = false;
$editRecordId = isset($_GET['edit']) ? (int) $_GET['edit'] : (isset($_POST['entry_id']) && isset($_POST['action']) && $_POST['action'] === 'save' ? (int) $_POST['entry_id'] : 0);
if ($financeRevenueTableReady && $editRecordId > 0) {
    $editResult = mysql_query("SELECT * FROM finance_revenue_entries WHERE id = '" . $editRecordId . "' LIMIT 1", $link);
    if ($editResult) {
        $editingEntry = mysql_fetch_assoc($editResult);
    }
}

$contractOptions = array();
if ($financeRevenueTableReady) {
    $contractsResult = mysql_query("SELECT c.contract_id, c.contreact_ref_no, b.name AS complex, f.floor_no AS subdivision, u.unit_no AS unit FROM tbl_contract c LEFT JOIN tbl_checklist_history ch ON ch.checlist_his_id = c.contract_booking_id LEFT JOIN tbl_add_unit u ON u.uid = IF(ch.history_unit > 0, ch.history_unit, c.contract_entity_id) LEFT JOIN tbl_building_floor bf ON bf.building_floor_id = u.building_floor_id LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id LEFT JOIN tbl_add_building_info b ON b.bldid = u.building_id WHERE c.contreact_ref_no <> '' GROUP BY c.contract_id, c.contreact_ref_no, b.name, f.floor_no, u.unit_no ORDER BY c.contract_id DESC", $link);
    if ($contractsResult) {
        while ($contractOption = mysql_fetch_assoc($contractsResult)) {
            $contractOptions[] = $contractOption;
        }
    }
}

$entryRows = $financeRevenueTableReady ? mysql_query("SELECT * FROM finance_revenue_entries ORDER BY adjustment_date DESC, id DESC", $link) : false;
$hasSubmittedValues = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save';
$formDate = $hasSubmittedValues && isset($_POST['adjustment_date']) ? $_POST['adjustment_date'] : ($editingEntry ? $editingEntry['adjustment_date'] : date('Y-m-d'));
$formContractId = $hasSubmittedValues && isset($_POST['contract_id']) ? (int) $_POST['contract_id'] : ($editingEntry ? (int) $editingEntry['contract_id'] : 0);
$formDescription1 = $hasSubmittedValues && isset($_POST['description1']) ? $_POST['description1'] : ($editingEntry ? $editingEntry['description1'] : '');
$formDescription2 = $hasSubmittedValues && isset($_POST['description2']) ? $_POST['description2'] : ($editingEntry ? $editingEntry['description2'] : '');
$formStatus = $hasSubmittedValues && isset($_POST['status']) ? $_POST['status'] : ($editingEntry ? $editingEntry['status'] : 'Active');
$formRevenue = $hasSubmittedValues && isset($_POST['revenue']) ? $_POST['revenue'] : ($editingEntry ? $editingEntry['revenue'] : '');
?>

<section class="content-header">
    <h1>Finance Revenue Report</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php">Home</a></li>
        <li>Report</li>
        <li class="active">Finance Revenue Report</li>
    </ol>
    <div class="topbackplusadd">
        <a class="btn btn-primary" href="#finance-revenue-form" title="Add finance revenue entry"><i class="fa fa-plus"></i></a>
        <a class="btn btn-primary" href="<?php echo WEB_URL; ?>dashboard.php" title="Home"><i class="fa fa-dashboard"></i></a>
    </div>
</section>

<section class="content">
    <?php if ($financeRevenueMessage !== '') { ?>
        <div class="alert alert-<?php echo financeRevenueText($financeRevenueMessageType); ?>" role="alert"><?php echo financeRevenueText($financeRevenueMessage); ?></div>
    <?php } ?>

    <div class="box box-info finance-revenue-box" id="finance-revenue-form">
        <div class="box-header"><h3 class="box-title"><?php echo $editingEntry ? 'Edit Finance Revenue Entry' : 'Add Finance Revenue Entry'; ?></h3></div>
        <div class="box-body">
            <?php if (($editingEntry && $financeRevenueCanEdit) || (!$editingEntry && $financeRevenueCanAdd)) { ?>
            <form method="post" action="<?php echo WEB_URL; ?>new_reports/finance_revenue_report.php" id="finance-revenue-entry-form" class="finance-revenue-form">
                <input type="hidden" name="csrf_token" value="<?php echo financeRevenueText($_SESSION['finance_revenue_csrf']); ?>">
                <input type="hidden" name="action" value="save">
                <?php if ($editingEntry) { ?><input type="hidden" name="entry_id" value="<?php echo (int) $editingEntry['id']; ?>"><?php } ?>
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="adjustment_date">Adjustment Date <span class="text-red">*</span></label>
                        <input type="date" class="form-control" id="adjustment_date" name="adjustment_date" value="<?php echo financeRevenueText($formDate); ?>" required>
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="contract_id">Select Contract <span class="text-red">*</span></label>
                        <select class="form-control" id="contract_id" name="contract_id" required>
                            <option value="">Select contract number</option>
                            <?php foreach ($contractOptions as $contractOption) { ?>
                            <option value="<?php echo (int) $contractOption['contract_id']; ?>" data-complex="<?php echo financeRevenueText($contractOption['complex']); ?>" data-subdivision="<?php echo financeRevenueText($contractOption['subdivision']); ?>" data-unit="<?php echo financeRevenueText($contractOption['unit']); ?>" <?php echo $formContractId === (int) $contractOption['contract_id'] ? 'selected' : ''; ?>><?php echo financeRevenueText($contractOption['contreact_ref_no']); ?></option>
                            <?php } ?>
                        </select>
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="complex">Complex</label>
                        <input type="text" class="form-control" id="complex" value="<?php echo financeRevenueText($editingEntry ? $editingEntry['complex'] : ''); ?>" readonly>
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="subdivision">Subdivision</label>
                        <input type="text" class="form-control" id="subdivision" value="<?php echo financeRevenueText($editingEntry ? $editingEntry['subdivision'] : ''); ?>" readonly>
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="unit">Unit</label>
                        <input type="text" class="form-control" id="unit" value="<?php echo financeRevenueText($editingEntry ? $editingEntry['unit'] : ''); ?>" readonly>
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="description1">Description 1 <span class="text-red">*</span></label>
                        <input type="text" class="form-control" id="description1" name="description1" value="<?php echo financeRevenueText($formDescription1); ?>" required maxlength="2000">
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="description2">Description 2</label>
                        <input type="text" class="form-control" id="description2" name="description2" value="<?php echo financeRevenueText($formDescription2); ?>" maxlength="2000">
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status"><option value="Active" <?php echo $formStatus === 'Active' ? 'selected' : ''; ?>>Active</option><option value="Inactive" <?php echo $formStatus === 'Inactive' ? 'selected' : ''; ?>>Inactive</option></select>
                    </div></div>
                    <div class="col-md-6 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="revenue">Revenue <span class="text-red">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="revenue" name="revenue" value="<?php echo financeRevenueText($formRevenue); ?>" required placeholder="Positive or negative amount">
                    </div></div>
                </div>
                <div class="finance-revenue-actions">
                    <button type="submit" class="btn btn-success">Save</button>
                    <?php if ($editingEntry) { ?><a class="btn btn-default" href="<?php echo WEB_URL; ?>new_reports/finance_revenue_report.php">Cancel</a><?php } ?>
                </div>
            </form>
            <?php } else { ?><p class="text-muted">You do not have permission to <?php echo $editingEntry ? 'edit' : 'add'; ?> entries.</p><?php } ?>
        </div>
    </div>

    <div class="box box-info finance-revenue-list-box">
        <div class="box-header"><h3 class="box-title">Finance Revenue Entries</h3></div>
        <div class="box-body table-responsive">
            <table id="finance-revenue-table" class="table table-bordered table-striped">
                <thead><tr><th>Adjustment Date</th><th>Contract</th><th>Complex</th><th>Subdivision</th><th>Unit</th><th>Description 1</th><th>Description 2</th><th>Status</th><th class="text-right">Revenue</th><th>Action</th></tr></thead>
                <tbody>
                <?php if ($entryRows) { while ($entry = mysql_fetch_assoc($entryRows)) { ?>
                    <tr>
                        <td data-order="<?php echo financeRevenueText($entry['adjustment_date']); ?>"><?php echo date('d-m-Y', strtotime($entry['adjustment_date'])); ?></td>
                        <td><?php echo financeRevenueText($entry['contract_reference']); ?></td>
                        <td><?php echo financeRevenueText($entry['complex']); ?></td>
                        <td><?php echo financeRevenueText($entry['subdivision']); ?></td>
                        <td><?php echo financeRevenueText($entry['unit']); ?></td>
                        <td><?php echo financeRevenueText($entry['description1']); ?></td>
                        <td><?php echo financeRevenueText($entry['description2']); ?></td>
                        <td><?php echo financeRevenueText($entry['status']); ?></td>
                        <td class="text-right"><?php echo number_format((float) $entry['revenue'], 2, '.', ','); ?></td>
                        <td>
                            <?php if ($financeRevenueCanEdit) { ?><a class="btn btn-primary btn-sm" href="<?php echo WEB_URL; ?>new_reports/finance_revenue_report.php?edit=<?php echo (int) $entry['id']; ?>" title="Edit"><i class="fa fa-pencil"></i></a><?php } ?>
                            <?php if ($financeRevenueCanDelete) { ?><form method="post" action="<?php echo WEB_URL; ?>new_reports/finance_revenue_report.php" style="display:inline" onsubmit="return confirm('Delete this finance revenue entry?');"><input type="hidden" name="csrf_token" value="<?php echo financeRevenueText($_SESSION['finance_revenue_csrf']); ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="entry_id" value="<?php echo (int) $entry['id']; ?>"><button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash-o"></i></button></form><?php } ?>
                        </td>
                    </tr>
                <?php } } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<style>
.finance-revenue-box { margin-bottom: 14px; }
.finance-revenue-box .box-body { padding: 15px 20px 12px; }
.finance-revenue-form .form-group { margin: 0 0 12px; }
.finance-revenue-form label { display: block; margin: 0 0 5px; font-weight: 600; }
.finance-revenue-form .form-control,
.finance-revenue-form .select2-container { width: 100% !important; }
.finance-revenue-actions { padding: 0 15px 3px; }
.finance-revenue-list-box { margin-top: 0; }
</style>

<script>
$(function () {
    var $contract = $('#contract_id');
    $contract.select2({width: '100%'});
    function setContractDetails() {
        var option = $contract.find(':selected');
        $('#complex').val(option.data('complex') || '');
        $('#subdivision').val(option.data('subdivision') || '');
        $('#unit').val(option.data('unit') || '');
    }
    $contract.on('change', setContractDetails);
    setContractDetails();
    $('#finance-revenue-table').DataTable({order: [[0, 'desc']]});
});
</script>
<?php require __DIR__ . '/../footer.php'; ?>

<?php
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');

if (!isset($_SESSION['objLogin'])) {
    header('Location: ' . WEB_URL . 'logout.php');
    exit;
}

$financeAdjustmentCanAdd = $_SESSION['login_type'] == 5;
$financeAdjustmentCanEdit = $_SESSION['login_type'] == 5;
$financeAdjustmentCanDelete = $_SESSION['login_type'] == 5;
if ($_SESSION['login_type'] != 5) {
    $financeAdjustmentPrivilege = mysql_query("SELECT p.`list`, p.`add`, p.`edit`, p.`delete` FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int) $_SESSION['login_type'] . "' AND m.module_name = 'Revenue Contract Report History' LIMIT 1", $link);
    $financeAdjustmentPrivilegeRow = $financeAdjustmentPrivilege ? mysql_fetch_assoc($financeAdjustmentPrivilege) : false;
    if (!$financeAdjustmentPrivilegeRow || $financeAdjustmentPrivilegeRow['list'] != 1) {
        header('Location: ' . WEB_URL . 'dashboard.php?ad=acd');
        exit;
    }
    $financeAdjustmentCanAdd = $financeAdjustmentPrivilegeRow['add'] == 1;
    $financeAdjustmentCanEdit = $financeAdjustmentPrivilegeRow['edit'] == 1;
    $financeAdjustmentCanDelete = $financeAdjustmentPrivilegeRow['delete'] == 1;
}

function financeAdjustmentEscape($value)
{
    global $link;
    return mysql_real_escape_string((string) $value, $link);
}

function financeAdjustmentText($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Use the contract's assigned unit when a historical location is unavailable.
$financeAdjustmentContractFields = "SELECT c.contract_id, c.contreact_ref_no,
    COALESCE(NULLIF(h.complex, ''), b.name, '') AS complex,
    COALESCE(NULLIF(h.sub_division, ''), f.floor_no, '') AS subdivision,
    COALESCE(NULLIF(h.unit, ''), u.unit_no, '') AS unit
    FROM tbl_contract c
    LEFT JOIN tbl_add_unit u ON u.uid = c.contract_entity_id
    LEFT JOIN tbl_building_floor bf ON bf.building_floor_id = u.building_floor_id
    LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
    LEFT JOIN tbl_add_building_info b ON b.bldid = bf.building_id";

$financeAdjustmentToday = date('Y-m-d');
$financeAdjustmentTableReady = mysql_query("CREATE TABLE IF NOT EXISTS finance_revenue_entries (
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

if (!isset($_SESSION['finance_revenue_csrf'])) {
    $_SESSION['finance_revenue_csrf'] = md5(uniqid((string) mt_rand(), true));
}

$financeAdjustmentMessage = '';
$financeAdjustmentMessageType = 'success';
if (!$financeAdjustmentTableReady) {
    $financeAdjustmentMessage = 'Finance Revenue adjustments could not be initialized.';
    $financeAdjustmentMessageType = 'danger';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
    if (!hash_equals($_SESSION['finance_revenue_csrf'], $postedToken)) {
        $financeAdjustmentMessage = 'Your session has expired. Refresh and try again.';
        $financeAdjustmentMessageType = 'danger';
    } else {
        $action = isset($_POST['finance_action']) ? $_POST['finance_action'] : '';
        $entryId = isset($_POST['entry_id']) ? (int) $_POST['entry_id'] : 0;
        if ($action === 'delete') {
            if (!$financeAdjustmentCanDelete) {
                $financeAdjustmentMessage = 'You do not have permission to delete adjustments.';
                $financeAdjustmentMessageType = 'danger';
            } elseif ($entryId < 1 || !mysql_query("DELETE FROM finance_revenue_entries WHERE id = '" . $entryId . "'", $link)) {
                $financeAdjustmentMessage = 'The adjustment could not be deleted.';
                $financeAdjustmentMessageType = 'danger';
            } else {
                header('Location: ' . WEB_URL . 'new_reports/finance_revenue_adjustments.php?message=deleted');
                exit;
            }
        } elseif ($action === 'save') {
            $isEdit = $entryId > 0;
            $maySave = $isEdit ? $financeAdjustmentCanEdit : $financeAdjustmentCanAdd;
            $adjustmentDate = isset($_POST['adjustment_date']) ? trim($_POST['adjustment_date']) : '';
            $contractId = isset($_POST['contract_id']) ? (int) $_POST['contract_id'] : 0;
            $description1 = isset($_POST['description1']) ? trim($_POST['description1']) : '';
            $description2 = isset($_POST['description2']) ? trim($_POST['description2']) : '';
            $status = isset($_POST['status']) && $_POST['status'] === 'Inactive' ? 'Inactive' : 'Active';
            $revenue = isset($_POST['revenue']) ? trim($_POST['revenue']) : '';
            $dateObject = DateTime::createFromFormat('!Y-m-d', $adjustmentDate);
            $validDate = $dateObject && $dateObject->format('Y-m-d') === $adjustmentDate && $adjustmentDate <= $financeAdjustmentToday;
            $validRevenue = $revenue !== '' && preg_match('/^[+-]?(?:\d+(?:\.\d{1,2})?|\.\d{1,2})$/', $revenue) && is_numeric($revenue) && abs((float) $revenue) <= 9999999999999.99;
            $contract = false;
            if ($maySave && $validDate && $contractId > 0 && $description1 !== '' && $validRevenue) {
                $contractQuery = mysql_query($financeAdjustmentContractFields . "
                    LEFT JOIN revenue_contact_report_history h ON h.rcrh_id = (
                        SELECT snapshot.rcrh_id FROM revenue_contact_report_history snapshot
                        WHERE snapshot.contract_id = c.contreact_ref_no
                          AND snapshot.rcrh_date <= '" . financeAdjustmentEscape($adjustmentDate) . "'
                        ORDER BY snapshot.rcrh_date DESC, snapshot.rcrh_id DESC LIMIT 1
                    )
                    WHERE c.contract_id = '" . $contractId . "'
                      AND c.contreact_ref_no <> '' LIMIT 1", $link);
                $contract = $contractQuery ? mysql_fetch_assoc($contractQuery) : false;
            }

            $financeAdjustmentValidationError = '';
            if (!$maySave) {
                $financeAdjustmentValidationError = 'You do not have permission to save adjustments.';
            } elseif (!$validDate) {
                $financeAdjustmentValidationError = 'Choose a current or past adjustment date.';
            } elseif ($description1 === '') {
                $financeAdjustmentValidationError = 'Enter Description 1.';
            } elseif (!$validRevenue) {
                $financeAdjustmentValidationError = 'Enter a valid revenue amount with up to two decimal places.';
            } elseif (!$contract) {
                $financeAdjustmentValidationError = 'Select an existing contract.';
            }

            if ($financeAdjustmentValidationError !== '') {
                $financeAdjustmentMessage = $financeAdjustmentValidationError;
                $financeAdjustmentMessageType = 'danger';
            } else {
                $values = "adjustment_date = '" . financeAdjustmentEscape($adjustmentDate) . "', contract_id = '" . $contractId . "', contract_reference = '" . financeAdjustmentEscape($contract['contreact_ref_no']) . "', complex = '" . financeAdjustmentEscape($contract['complex']) . "', subdivision = '" . financeAdjustmentEscape($contract['subdivision']) . "', unit = '" . financeAdjustmentEscape($contract['unit']) . "', description1 = '" . financeAdjustmentEscape($description1) . "', description2 = '" . financeAdjustmentEscape($description2) . "', status = '" . financeAdjustmentEscape($status) . "', revenue = '" . financeAdjustmentEscape(number_format((float) $revenue, 2, '.', '')) . "'";
                $saved = $isEdit
                    ? mysql_query("UPDATE finance_revenue_entries SET " . $values . " WHERE id = '" . $entryId . "'", $link)
                    : mysql_query("INSERT INTO finance_revenue_entries SET " . $values, $link);
                if ($saved) {
                    header('Location: ' . WEB_URL . 'new_reports/finance_revenue_adjustments.php?message=' . ($isEdit ? 'updated' : 'added'));
                    exit;
                }
                $financeAdjustmentMessage = 'The adjustment could not be saved.';
                $financeAdjustmentMessageType = 'danger';
            }
        }
    }
}

if (isset($_GET['message'])) {
    $messageMap = array('added' => 'Finance Revenue adjustment added.', 'updated' => 'Finance Revenue adjustment updated.', 'deleted' => 'Finance Revenue adjustment deleted.');
    if (isset($messageMap[$_GET['message']])) {
        $financeAdjustmentMessage = $messageMap[$_GET['message']];
    }
}

$editingAdjustment = false;
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : (isset($_POST['entry_id']) && isset($_POST['finance_action']) && $_POST['finance_action'] === 'save' ? (int) $_POST['entry_id'] : 0);
if ($financeAdjustmentTableReady && $editId > 0) {
    $editQuery = mysql_query("SELECT * FROM finance_revenue_entries WHERE id = '" . $editId . "' AND adjustment_date <= '" . $financeAdjustmentToday . "' LIMIT 1", $link);
    $editingAdjustment = $editQuery ? mysql_fetch_assoc($editQuery) : false;
}

$contractOptions = array();
if ($financeAdjustmentTableReady) {
    $optionsQuery = mysql_query($financeAdjustmentContractFields . "
        LEFT JOIN (
            SELECT contract_id, MAX(rcrh_id) AS latest_id
            FROM revenue_contact_report_history
            WHERE rcrh_date <= '" . $financeAdjustmentToday . "'
            GROUP BY contract_id
        ) latest ON latest.contract_id = c.contreact_ref_no
        LEFT JOIN revenue_contact_report_history h ON h.rcrh_id = latest.latest_id
        WHERE c.contreact_ref_no <> ''
        ORDER BY c.contreact_ref_no", $link);
    if ($optionsQuery) {
        while ($option = mysql_fetch_assoc($optionsQuery)) {
            $contractOptions[] = $option;
        }
    }
}

$entriesQuery = $financeAdjustmentTableReady ? mysql_query("SELECT * FROM finance_revenue_entries WHERE adjustment_date <= '" . $financeAdjustmentToday . "' ORDER BY adjustment_date DESC, id DESC", $link) : false;
$submittedValues = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finance_action']) && $_POST['finance_action'] === 'save';
$formDate = $submittedValues && isset($_POST['adjustment_date']) ? $_POST['adjustment_date'] : ($editingAdjustment ? $editingAdjustment['adjustment_date'] : $financeAdjustmentToday);
$formContractId = $submittedValues && isset($_POST['contract_id']) ? (int) $_POST['contract_id'] : ($editingAdjustment ? (int) $editingAdjustment['contract_id'] : 0);
$formDescription1 = $submittedValues && isset($_POST['description1']) ? $_POST['description1'] : ($editingAdjustment ? $editingAdjustment['description1'] : '');
$formDescription2 = $submittedValues && isset($_POST['description2']) ? $_POST['description2'] : ($editingAdjustment ? $editingAdjustment['description2'] : '');
$formStatus = $submittedValues && isset($_POST['status']) ? $_POST['status'] : ($editingAdjustment ? $editingAdjustment['status'] : 'Active');
$formRevenue = $submittedValues && isset($_POST['revenue']) ? $_POST['revenue'] : ($editingAdjustment ? $editingAdjustment['revenue'] : '');
?>

<section class="content-header">
    <h1>Finance Revenue Adjustments</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php">Home</a></li>
        <li>CRM</li>
        <li class="active">Finance Revenue Adjustments</li>
    </ol>
    <div class="topbackplusadd">
        <a class="btn btn-primary" href="<?php echo WEB_URL; ?>new_reports/finance_revenue_report.php" title="Finance Revenue Report"><i class="fa fa-bar-chart"></i></a>
        <a class="btn btn-primary" href="<?php echo WEB_URL; ?>dashboard.php" title="Home"><i class="fa fa-dashboard"></i></a>
    </div>
</section>

<section class="content">
    <?php if ($financeAdjustmentMessage !== '') { ?>
        <div class="alert alert-<?php echo financeAdjustmentText($financeAdjustmentMessageType); ?>" role="alert"><?php echo financeAdjustmentText($financeAdjustmentMessage); ?></div>
    <?php } ?>

    <div class="box box-info">
        <div class="box-header"><h3 class="box-title"><?php echo $editingAdjustment ? 'Edit Finance Revenue Adjustment' : 'Add Finance Revenue Adjustment'; ?></h3></div>
        <div class="box-body">
            <?php if (($editingAdjustment && $financeAdjustmentCanEdit) || (!$editingAdjustment && $financeAdjustmentCanAdd)) { ?>
            <form method="post" action="<?php echo WEB_URL; ?>new_reports/finance_revenue_adjustments.php" class="finance-adjustment-form">
                <input type="hidden" name="csrf_token" value="<?php echo financeAdjustmentText($_SESSION['finance_revenue_csrf']); ?>">
                <input type="hidden" name="finance_action" value="save">
                <?php if ($editingAdjustment) { ?><input type="hidden" name="entry_id" value="<?php echo (int) $editingAdjustment['id']; ?>"><?php } ?>
                <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="adjustment_date">Adjustment Date <span class="text-red">*</span></label>
                        <input type="date" class="form-control" id="adjustment_date" name="adjustment_date" max="<?php echo financeAdjustmentText($financeAdjustmentToday); ?>" value="<?php echo financeAdjustmentText($formDate); ?>" required>
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="contract_id">Select Contract <span class="text-red">*</span></label>
                        <select class="form-control" id="contract_id" name="contract_id" required>
                            <option value="">Select contract number</option>
                            <?php foreach ($contractOptions as $option) { ?>
                            <option value="<?php echo (int) $option['contract_id']; ?>" data-complex="<?php echo financeAdjustmentText($option['complex']); ?>" data-subdivision="<?php echo financeAdjustmentText($option['subdivision']); ?>" data-unit="<?php echo financeAdjustmentText($option['unit']); ?>" <?php echo $formContractId === (int) $option['contract_id'] ? 'selected' : ''; ?>><?php echo financeAdjustmentText($option['contreact_ref_no']); ?></option>
                            <?php } ?>
                        </select>
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="complex">Complex</label>
                        <input type="text" class="form-control" id="complex" value="<?php echo financeAdjustmentText($editingAdjustment ? $editingAdjustment['complex'] : ''); ?>" readonly>
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="subdivision">Subdivision</label>
                        <input type="text" class="form-control" id="subdivision" value="<?php echo financeAdjustmentText($editingAdjustment ? $editingAdjustment['subdivision'] : ''); ?>" readonly>
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="unit">Unit</label>
                        <input type="text" class="form-control" id="unit" value="<?php echo financeAdjustmentText($editingAdjustment ? $editingAdjustment['unit'] : ''); ?>" readonly>
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="description1">Description 1 <span class="text-red">*</span></label>
                        <input type="text" class="form-control" id="description1" name="description1" maxlength="2000" value="<?php echo financeAdjustmentText($formDescription1); ?>" required>
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="description2">Description 2</label>
                        <input type="text" class="form-control" id="description2" name="description2" maxlength="2000" value="<?php echo financeAdjustmentText($formDescription2); ?>">
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status"><option value="Active" <?php echo $formStatus === 'Active' ? 'selected' : ''; ?>>Active</option><option value="Inactive" <?php echo $formStatus === 'Inactive' ? 'selected' : ''; ?>>Inactive</option></select>
                    </div></div>
                    <div class="col-md-4 col-sm-6 col-xs-12"><div class="form-group">
                        <label for="revenue">Revenue <span class="text-red">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="revenue" name="revenue" placeholder="Positive or negative amount" value="<?php echo financeAdjustmentText($formRevenue); ?>" required>
                    </div></div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Save Adjustment</button>
                    <?php if ($editingAdjustment) { ?><a class="btn btn-default" href="<?php echo WEB_URL; ?>new_reports/finance_revenue_adjustments.php">Cancel</a><?php } ?>
                </div>
            </form>
            <?php } else { ?><p class="text-muted">You do not have permission to <?php echo $editingAdjustment ? 'edit' : 'add'; ?> adjustments.</p><?php } ?>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-header"><h3 class="box-title">Finance Revenue Adjustment History</h3></div>
        <div class="box-body table-responsive">
            <table id="finance-adjustment-table" class="table table-bordered table-striped">
                <thead><tr><th>Date</th><th>Contract</th><th>Complex</th><th>Subdivision</th><th>Unit</th><th>Description 1</th><th>Description 2</th><th>Status</th><th class="text-right">Adjustment</th><th>Action</th></tr></thead>
                <tbody>
                <?php if ($entriesQuery) { while ($entry = mysql_fetch_assoc($entriesQuery)) { ?>
                    <tr>
                        <td data-order="<?php echo financeAdjustmentText($entry['adjustment_date']); ?>"><?php echo date('d-m-Y', strtotime($entry['adjustment_date'])); ?></td>
                        <td><?php echo financeAdjustmentText($entry['contract_reference']); ?></td>
                        <td><?php echo financeAdjustmentText($entry['complex']); ?></td>
                        <td><?php echo financeAdjustmentText($entry['subdivision']); ?></td>
                        <td><?php echo financeAdjustmentText($entry['unit']); ?></td>
                        <td><?php echo financeAdjustmentText($entry['description1']); ?></td>
                        <td><?php echo financeAdjustmentText($entry['description2']); ?></td>
                        <td><?php echo financeAdjustmentText($entry['status']); ?></td>
                        <td class="text-right"><?php echo ($entry['revenue'] >= 0 ? '+' : '') . number_format((float) $entry['revenue'], 2, '.', ','); ?></td>
                        <td>
                            <?php if ($financeAdjustmentCanEdit) { ?><a class="btn btn-primary btn-sm" href="<?php echo WEB_URL; ?>new_reports/finance_revenue_adjustments.php?edit=<?php echo (int) $entry['id']; ?>" title="Edit"><i class="fa fa-pencil"></i></a><?php } ?>
                            <?php if ($financeAdjustmentCanDelete) { ?><form method="post" action="<?php echo WEB_URL; ?>new_reports/finance_revenue_adjustments.php" style="display:inline" onsubmit="return confirm('Delete this finance revenue adjustment?');"><input type="hidden" name="csrf_token" value="<?php echo financeAdjustmentText($_SESSION['finance_revenue_csrf']); ?>"><input type="hidden" name="finance_action" value="delete"><input type="hidden" name="entry_id" value="<?php echo (int) $entry['id']; ?>"><button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash-o"></i></button></form><?php } ?>
                        </td>
                    </tr>
                <?php } } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<style>
.finance-adjustment-form .form-group { margin: 0 0 12px; }
.finance-adjustment-form label { display: block; margin: 0 0 5px; font-weight: 600; }
.finance-adjustment-form .form-control, .finance-adjustment-form .select2-container { width: 100% !important; }
.finance-adjustment-form .form-actions { padding: 0 15px 5px; }
</style>
<script>
$(function () {
    var $contract = $('#contract_id');
    $contract.select2({width: '100%'});
    function syncContract() {
        var option = $contract.find(':selected');
        $('#complex').val(option.data('complex') || '');
        $('#subdivision').val(option.data('subdivision') || '');
        $('#unit').val(option.data('unit') || '');
    }
    $contract.on('change', syncContract);
    syncContract();
    $('#finance-adjustment-table').DataTable({order: [[0, 'desc']]});
});
</script>
<?php include('../footer.php'); ?>

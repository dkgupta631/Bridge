<?php
include __DIR__ . '/../header.php';

if (!isset($_SESSION['objLogin'])) {
    header('Location: ' . WEB_URL . 'logout.php');
    exit;
}

if ($_SESSION['login_type'] != 5) {
    $permission = mysql_query(
        "SELECT p.list FROM privileges p JOIN modules m ON m.module_id = p.module
         WHERE p.user_type = " . (int) $_SESSION['login_type'] . "
           AND m.module_name = 'Revenue Contract Report History' LIMIT 1",
        $link
    );
    $access = $permission ? mysql_fetch_assoc($permission) : false;
    if (!$access || $access['list'] != 1) {
        header('Location: ' . WEB_URL . 'dashboard.php?ad=acd');
        exit;
    }
}

function financeAdjustmentReportText($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function financeAdjustmentReportDate($value, $today)
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value) || $value > $today) {
        return false;
    }
    return checkdate((int) substr($value, 5, 2), (int) substr($value, 8, 2), (int) substr($value, 0, 4));
}

function financeAdjustmentReportMoney($cents)
{
    $sign = $cents < 0 ? '-' : ($cents > 0 ? '+' : '');
    return $sign . '$ ' . number_format(abs($cents) / 100, 2);
}

function financeAdjustmentReportFilterId($key)
{
    return isset($_GET[$key]) && is_string($_GET[$key]) && ctype_digit($_GET[$key])
        ? (int) $_GET[$key] : 0;
}

$complexes = $subdivisions = $units = array();
$locations = mysql_query(
    "SELECT b.bldid, b.name, bf.building_floor_id, f.floor_no, u.uid, u.unit_no
     FROM tbl_add_building_info b
     LEFT JOIN tbl_building_floor bf ON bf.building_id = b.bldid
     LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
     LEFT JOIN tbl_add_unit u ON u.building_floor_id = bf.building_floor_id
     ORDER BY b.name, f.floor_no, u.unit_no",
    $link
);
while ($locations && $location = mysql_fetch_assoc($locations)) {
    $complexes[(int) $location['bldid']] = $location['name'];
    if ($location['building_floor_id'] && $location['floor_no'] !== null) {
        $subdivisions[(int) $location['building_floor_id']] = array(
            'parent' => (int) $location['bldid'], 'label' => $location['floor_no']
        );
    }
    if ($location['uid']) {
        $units[(int) $location['uid']] = array(
            'parent' => (int) $location['building_floor_id'], 'label' => $location['unit_no']
        );
    }
}
$complexId = financeAdjustmentReportFilterId('srh_complex');
$subdivisionId = financeAdjustmentReportFilterId('srh_floor');
$unitId = financeAdjustmentReportFilterId('srh_unit');
if (!isset($complexes[$complexId])) {
    $complexId = 0;
}
if (!$complexId || !isset($subdivisions[$subdivisionId]) || $subdivisions[$subdivisionId]['parent'] !== $complexId) {
    $subdivisionId = 0;
}
if (!$subdivisionId || !isset($units[$unitId]) || $units[$unitId]['parent'] !== $subdivisionId) {
    $unitId = 0;
}

$locationFilters = '';
foreach (array(
    'complex' => $complexId ? $complexes[$complexId] : null,
    'subdivision' => $subdivisionId ? $subdivisions[$subdivisionId]['label'] : null,
    'unit' => $unitId ? $units[$unitId]['label'] : null
) as $column => $label) {
    if ($label !== null) {
        $locationFilters .= " AND " . $column . " = '" . mysql_real_escape_string($label, $link) . "'";
    }
}

$today = date('Y-m-d');
$from = isset($_GET['from_date']) && is_string($_GET['from_date']) ? $_GET['from_date'] : $today;
$to = isset($_GET['to_date']) && is_string($_GET['to_date']) ? $_GET['to_date'] : $from;
$dateError = '';
$readFailed = false;
$days = array();
$total = 0;
$entryCount = 0;
if (!financeAdjustmentReportDate($from, $today) || !financeAdjustmentReportDate($to, $today)) {
    $dateError = 'Select valid dates through today.';
} elseif ($from > $to) {
    $dateError = 'To Date must be on or after From Date.';
} else {
    $entries = mysql_query(
        "SELECT adjustment_date, contract_reference, complex, subdivision, unit,
                description1, description2, CAST(revenue * 100 AS SIGNED) AS amount_cents
         FROM finance_revenue_entries
         WHERE status = 'Active' AND adjustment_date BETWEEN '" . $from . "' AND '" . $to . "'
         " . $locationFilters . " ORDER BY adjustment_date, id",
        $link
    );
    $readFailed = !$entries;
    while ($entries && $entry = mysql_fetch_assoc($entries)) {
        $date = $entry['adjustment_date'];
        if (!isset($days[$date])) {
            $days[$date] = array('total' => 0, 'entries' => array());
        }
        $amount = (int) $entry['amount_cents'];
        $days[$date]['entries'][] = $entry;
        $days[$date]['total'] += $amount;
        $total += $amount;
        $entryCount++;
    }
}
?>
<section class="content-header">
    <h1>Finance Adjustment Report</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>Reports</li>
        <li class="active">Finance Adjustment Report</li>
    </ol>
</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-body">
            <form action="<?php echo WEB_URL; ?>new_reports/finance_adjustment_report.php" method="get">
                <div class="row">
                    <div class="col-sm-4 form-group">
                        <label for="finance-adjustment-complex">Complex</label>
                        <select class="form-control" id="finance-adjustment-complex" name="srh_complex">
                            <option value="">All</option>
                            <?php foreach ($complexes as $id => $label) { ?>
                                <option value="<?php echo $id; ?>"<?php if ($id === $complexId) { ?> selected<?php } ?>><?php echo financeAdjustmentReportText($label); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-4 form-group">
                        <label for="finance-adjustment-subdivision">Sub Division</label>
                        <select class="form-control" id="finance-adjustment-subdivision" name="srh_floor">
                            <option value="">All</option>
                            <?php foreach ($subdivisions as $id => $location) {
                                if ($location['parent'] !== $complexId) { continue; } ?>
                                <option value="<?php echo $id; ?>"<?php if ($id === $subdivisionId) { ?> selected<?php } ?>><?php echo financeAdjustmentReportText($location['label']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-4 form-group">
                        <label for="finance-adjustment-unit">Unit</label>
                        <select class="form-control" id="finance-adjustment-unit" name="srh_unit">
                            <option value="">All</option>
                            <?php foreach ($units as $id => $location) {
                                if (!$subdivisionId || $location['parent'] !== $subdivisionId) { continue; } ?>
                                <option value="<?php echo $id; ?>"<?php if ($id === $unitId) { ?> selected<?php } ?>><?php echo financeAdjustmentReportText($location['label']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4 form-group">
                        <label for="finance-adjustment-from">From Date</label>
                        <input type="date" class="form-control" id="finance-adjustment-from" name="from_date"
                               value="<?php echo financeAdjustmentReportText($from); ?>" max="<?php echo $today; ?>" required>
                    </div>
                    <div class="col-sm-4 form-group">
                        <label for="finance-adjustment-to">To Date</label>
                        <input type="date" class="form-control" id="finance-adjustment-to" name="to_date"
                               value="<?php echo financeAdjustmentReportText($to); ?>" max="<?php echo $today; ?>" required>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Submit</button>
            </form>
        </div>
    </div>
    <?php if ($dateError) { ?>
        <p class="alert alert-danger" role="alert"><?php echo financeAdjustmentReportText($dateError); ?></p>
    <?php } elseif ($readFailed) { ?>
        <div class="box box-primary"><div class="box-body">Finance adjustments are unavailable for this report.</div></div>
    <?php } else { ?>
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Total Adjustments <strong><?php echo financeAdjustmentReportMoney($total); ?></strong></h3>
            </div>
            <div class="box-body">
                <p><?php echo $entryCount; ?> adjustment<?php echo $entryCount === 1 ? '' : 's'; ?></p>
                <?php if (!$days) { ?>
                    <p>No active adjustments in this date range.</p>
                <?php } else {
                    if ($from !== $to) { ?><h4>Daily Adjustments</h4><?php }
                    foreach ($days as $date => $day) {
                        if ($from !== $to) { ?>
                            <details style="margin-bottom: 10px;">
                                <summary style="cursor: pointer; padding: 8px 0;">
                                    <?php echo date('d-m-Y', strtotime($date)); ?> &mdash;
                                    <strong><?php echo financeAdjustmentReportMoney($day['total']); ?></strong>
                                    (<?php echo count($day['entries']); ?>)
                                </summary>
                        <?php } ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead><tr>
                                    <th scope="col">Contract</th><th scope="col">Complex</th>
                                    <th scope="col">Subdivision</th><th scope="col">Unit</th>
                                    <th scope="col">Description 1</th><th scope="col">Description 2</th>
                                    <th scope="col" class="text-right">Adjustment</th>
                                </tr></thead>
                                <tbody>
                                    <?php foreach ($day['entries'] as $entry) { ?>
                                        <tr>
                                            <?php foreach (array('contract_reference', 'complex', 'subdivision', 'unit', 'description1', 'description2') as $field) { ?>
                                                <td><?php echo financeAdjustmentReportText($entry[$field]); ?></td>
                                            <?php } ?>
                                            <td class="text-right"><?php echo financeAdjustmentReportMoney((int) $entry['amount_cents']); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if ($from !== $to) { ?></details><?php }
                    }
                } ?>
            </div>
        </div>
    <?php } ?>
</section>

<script>
(function () {
    var complex = document.getElementById('finance-adjustment-complex');
    var subdivision = document.getElementById('finance-adjustment-subdivision');
    var unit = document.getElementById('finance-adjustment-unit');
    var subdivisions = <?php echo json_encode((object) $subdivisions, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?: '{}'; ?>;
    var units = <?php echo json_encode((object) $units, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?: '{}'; ?>;

    function setOptions(select, locations, parentId) {
        select.options.length = 1;
        select.value = '';
        if (!parentId) { return; }
        var options = Object.keys(locations).filter(function (id) {
            return locations[id].parent === Number(parentId);
        });
        options.sort(function (a, b) {
            return locations[a].label.localeCompare(locations[b].label);
        });
        options.forEach(function (id) {
            select.add(new Option(locations[id].label, id));
        });
    }

    complex.addEventListener('change', function () {
        setOptions(subdivision, subdivisions, complex.value);
        setOptions(unit, units, '');
    });
    subdivision.addEventListener('change', function () {
        setOptions(unit, units, subdivision.value);
    });

    var from = document.getElementById('finance-adjustment-from');
    var to = document.getElementById('finance-adjustment-to');
    function updateToDateMin(event) {
        to.min = from.value;
        if (event && from.value && to.value && to.value < from.value) {
            to.value = from.value;
        }
    }
    from.addEventListener('input', updateToDateMin);
    from.addEventListener('change', updateToDateMin);
    updateToDateMin();
}());
</script>
<?php include __DIR__ . '/../footer.php'; ?>

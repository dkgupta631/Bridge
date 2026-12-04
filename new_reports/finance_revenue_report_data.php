<?php
// The date is validated and normalized by the report page before either query runs.
$adjustmentsForDate = "
    SELECT a.adj_rec_id, a.adj_date, a.adj_amount, a.adj_receipt_no,
           c.contract_reference
    FROM receipt_adjustment AS a
    LEFT JOIN invoice AS i ON i.invoice_id = a.invoice_id
    LEFT JOIN (
        SELECT contract_booking_id, MAX(contreact_ref_no) AS contract_reference
        FROM tbl_contract
        WHERE contract_booking_id > 0
          AND contreact_ref_no <> ''
        GROUP BY contract_booking_id
        HAVING COUNT(DISTINCT contreact_ref_no) = 1
    ) AS c ON c.contract_booking_id = i.deal_id
    WHERE a.adj_date = '$reportDate'";

if ($isAdjustmentReport) {
    $reportRows = mysql_query("
        SELECT a.adj_date AS report_date, a.adj_amount AS adjustment,
               COALESCE(a.contract_reference,
                        CONCAT('Adjustment receipt ', NULLIF(a.adj_receipt_no, '')),
                        CONCAT('Adjustment #', a.adj_rec_id)) AS description
        FROM ($adjustmentsForDate) AS a
        ORDER BY a.adj_rec_id", $link);
} else {
    $reportRows = mysql_query("
        SELECT h.rcrh_date AS report_date, h.contract_id AS description,
               SUM(CAST(h.revenue AS DECIMAL(20,2))) AS revenue, a.adjustment
        FROM revenue_contact_report_history AS h
        LEFT JOIN (
            SELECT contract_reference, SUM(CAST(adj_amount AS DECIMAL(20,2))) AS adjustment
            FROM ($adjustmentsForDate) AS receipt_adjustments
            WHERE contract_reference IS NOT NULL
            GROUP BY contract_reference
        ) AS a ON a.contract_reference = h.contract_id
        WHERE h.rcrh_date = '$reportDate'
        GROUP BY h.rcrh_date, h.contract_id, a.adjustment
        ORDER BY h.contract_id", $link);
}

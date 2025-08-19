<?php
// --- Inputs ---
$county   = $_POST['county'] ?? '';
$type     = $_POST['eviction_type'] ?? '';
$amount   = $_POST['amount'] ?? '';
$extras   = $_POST['extras'] ?? [];
$qty_additional_defendants = isset($_POST['extra_defendants']) ? max(0, intval($_POST['extra_defendants'])) : 0;

// --- Base prices: Up to $10,000 ---
// Surcharges are applied below for higher amounts.
$base_up_to_10k = [
    'residential' => [
        'la'             => 1395,
        'orange'         => 1195,
        'riverside'      => 1195,
        'san_bernardino' => 1195,
        'kern'           => 1395,
        'san_diego'      => 1595,
    ],
    'commercial' => [
        'la'             => 1595,
        'orange'         => 1395,
        'riverside'      => 1395,
        'san_bernardino' => 1395,
        'kern'           => 1595,
        'san_diego'      => 1795,
    ],
];

// --- Surcharges for amounts in controversy ---
$surcharges = [
    'under_10k' => 0,
    '10k_25k'   => 200,
    'over_25k'  => 300,
];

// --- Build base ---
$base = 0;
$line_items = [];

if (isset($base_up_to_10k[$type][$county])) {
    $base = $base_up_to_10k[$type][$county];
    $line_items[] = [
        'label' => ucfirst(str_replace('_', ' ', $type)) . " uncontested eviction (" . ucwords(str_replace('_', ' ', $county)) . ", up to \$10,000)",
        'amount' => $base,
    ];
} else {
    $line_items[] = ['label' => 'Base eviction (not configured)', 'amount' => 0];
}

$amt_adj = $surcharges[$amount] ?? 0;
if ($amt_adj > 0) {
    $label = ($amount === '10k_25k') ? '$10,000–$25,000 surcharge' : '$25,000+ surcharge';
    $line_items[] = ['label' => $label, 'amount' => $amt_adj];
}
$subtotal = $base + $amt_adj;

// --- Extra services (checkbox add-ons) ---
// Keys match the form’s checkbox values.
$extra_services = [
    // Collections / judgments / recording
    'mobile_home_title_search'         => 75.00,
    'prep_585_default_judgment'        => 250.00,
    'preparing_issuance_recording'     => 142.50,
    'renewal_of_judgment'              => 175.00,
    'small_claims_demand_letter'       => 75.00,
    'small_claims_service_base'        => 400.00, // up to 2 defendants; see quantity below
    'warehouseman_sale'                => 1185.00,
    'bankruptcy_relief'                => 1500.00,

    // Appearances - Ex Parte (first hour)
    'exparte_kern'                     => 795.00,
    'exparte_los_angeles'              => 595.00,
    'exparte_orange'                   => 595.00,
    'exparte_riverside'                => 495.00,
    'exparte_san_bernardino'           => 495.00,
    'exparte_san_diego'                => 795.00,
    'exparte_joshua_tree'              => 795.00,

    // Appearances - Trial (first hour)
    'trial_kern'                       => 795.00,
    'trial_los_angeles'                => 595.00,
    'trial_orange'                     => 595.00,
    'trial_riverside'                  => 495.00,
    'trial_san_bernardino'             => 495.00,
    'trial_san_diego'                  => 795.00,
    'trial_joshua_tree'                => 795.00,

    'deposition_appearance'            => 795.00,
    'sub_in_at_trial'                  => 795.00,

    // Motions / pleadings / discovery
    'prep_deposition_responses'        => 750.00,
    'opp_to_defendants_motion'         => 450.00,
    'remand_motion'                    => 1500.00,
    'settlement_agreement'             => 350.00,
    'stipulations'                     => 375.00,
    'summary_judgment_motion'          => 1500.00,
    'decl_non_compliance'              => 575.00,
    'propound_discovery'               => 450.00,
    'respond_to_discovery'             => 450.00,

    // Notices & services
    'posting_order_unserved'           => 150.00,
    'pre_judgment_claim'               => 50.00,  // delays eviction 5 days
    'reposting_for_lockout'            => 350.00,
    'sheriff_lockout'                  => 215.00,

    // Money judgment filing
    'prep_file_money_judgment_585'     => 250.00,

    // Foreclosure notice
    'prep_service_foreclosure_notice'  => 250.00,

    // 3-Day / 30 / 60 / 90 / other notices
    '3d_commercial_notice'             => 350.00,
    '3d_cov_with_3d_quit'              => 425.00,
    '3d_covenant_notice'               => 175.00,
    '3d_pay_or_quit'                   => 175.00,
    '3d_to_quit'                       => 350.00,
    '3_3_60_day_notice'                => 175.00,
    '30_day_notice'                    => 175.00,
    '30_day_notice_escrow'             => 250.00,
    '30_day_notice_tenancy_at_will'    => 250.00,
    '60_day_notice'                    => 175.00,
    '60_day_ab_exempt_notice'          => 400.00,
    '7_14_day_notice'                  => 175.00,
    '90_day_notice'                    => 175.00,
    '90_day_section8_notice'           => 250.00,
    'forcible_detainer_notice'         => 250.00,
    'change_terms_of_tenancy_notice'   => 250.00,

    // Letters / claims
    'attorney_letters'                 => 350.00,
    'third_party_claim'                => 175.00,

    // Jury-related
    'jury_trial_prep'                  => 2500.00,
    'jury_trial_retainer'              => 7500.00,
];

// Totals for extras
$extras_total = 0.0;

// Fixed-price extras via checkboxes
foreach ($extras as $key) {
    if (isset($extra_services[$key])) {
        $extras_total += $extra_services[$key];
        $line_items[] = ['label' => extras_label($key), 'amount' => $extra_services[$key]];
    }
}

// Small claims service — base + additional defendants
if (in_array('small_claims_service_base', $extras, true)) {
    // $400 base already added above; just add per-additional-defendant
    $addl = $qty_additional_defendants * 100.00;
    if ($addl > 0) {
        $extras_total += $addl;
        $line_items[] = [
            'label' => "Small Claims: additional defendants ({$qty_additional_defendants} × \$100)",
            'amount' => $addl,
        ];
    }
}

// --- Final total ---
$total = $subtotal + $extras_total;

// Helper: human labels for extras (clean up underscores & map some nicer names)
function extras_label($key)
{
    $map = [
        'mobile_home_title_search'        => 'Mobile Home Title Search',
        'prep_585_default_judgment'       => 'Preparation of 585 Default Judgment',
        'preparing_issuance_recording'    => 'Preparing, Issuance and Recording',
        'renewal_of_judgment'             => 'Renewal of Judgment Costs',
        'small_claims_demand_letter'      => 'Small Claims Demand Letter',
        'small_claims_service_base'       => 'Small Claims Service (up to 2 defendants)',
        'warehouseman_sale'               => 'Warehouseman Sale',
        'bankruptcy_relief'               => 'Bankruptcy Relief',
        'exparte_kern'                    => 'Ex Parte Kern County (first hour)',
        'exparte_los_angeles'             => 'Ex Parte Los Angeles (first hour)',
        'exparte_orange'                  => 'Ex Parte Orange County (first hour)',
        'exparte_riverside'               => 'Ex Parte Riverside County (first hour)',
        'exparte_san_bernardino'          => 'Ex Parte San Bernardino County (first hour)',
        'exparte_san_diego'               => 'Ex Parte San Diego County (first hour)',
        'exparte_joshua_tree'             => 'Ex Parte Joshua Tree (first hour)',
        'trial_kern'                      => 'Kern County Trial Appearance (first hour)',
        'trial_los_angeles'               => 'Los Angeles County Trial Appearance (first hour)',
        'trial_orange'                    => 'Orange County Trial Appearance (first hour)',
        'trial_riverside'                 => 'Riverside County Trial Appearance (first hour)',
        'trial_san_bernardino'            => 'San Bernardino County Trial Appearance (first hour)',
        'trial_san_diego'                 => 'San Diego County Trial Appearance (first hour)',
        'trial_joshua_tree'               => 'Joshua Tree Trial Appearance (first hour)',
        'deposition_appearance'           => 'Deposition Appearance',
        'sub_in_at_trial'                 => 'Sub In at Trial',
        'prep_deposition_responses'       => 'Preparation of Deposition Responses',
        'opp_to_defendants_motion'        => 'Preparation of Opposition to Defendant’s Motion',
        'remand_motion'                   => 'Preparation of Remand Motion',
        'settlement_agreement'            => 'Preparation of Settlement Agreement',
        'stipulations'                    => 'Preparation of Stipulations',
        'summary_judgment_motion'         => 'Preparation of Summary Judgment Motion',
        'decl_non_compliance'             => 'Preparing & Filing Declaration of Non-Compliance',
        'propound_discovery'              => 'Propound Discovery',
        'respond_to_discovery'            => 'Respond to Discovery Propounded on Plaintiff',
        'posting_order_unserved'          => 'Posting Order (Unable to Serve Tenant)',
        'pre_judgment_claim'              => 'Pre-Judgment Claim (delays eviction 5 days)',
        'reposting_for_lockout'           => 'Reposting for Lockout',
        'sheriff_lockout'                 => 'Sheriff Lockout Service',
        'prep_file_money_judgment_585'    => 'Preparation & Filing of Money Judgment (585)',
        'prep_service_foreclosure_notice' => 'Preparation & Service of Foreclosure Notice',
        '3d_commercial_notice'            => 'Preparation & Service of 3-Day Commercial Notice',
        '3d_cov_with_3d_quit'             => 'Preparation & Service of 3-Day COV Notice with 3-Day to Quit',
        '3d_covenant_notice'              => 'Preparation & Service of 3-Day Covenant Notice',
        '3d_pay_or_quit'                  => 'Preparation & Service of 3-Day Notice to Pay or Quit',
        '3d_to_quit'                      => 'Preparation & Service of 3-Day to Quit Notice',
        '3_3_60_day_notice'               => 'Preparation & Service of 3/3/60 Day Notice',
        '30_day_notice'                   => 'Preparation & Service of 30-Day Notice',
        '30_day_notice_escrow'            => 'Preparation & Service of 30-Day Notice (Escrow)',
        '30_day_notice_tenancy_at_will'   => 'Preparation & Service of 30-Day Notice (Tenancy at Will)',
        '60_day_notice'                   => 'Preparation & Service of 60-Day Notice',
        '60_day_ab_exempt_notice'         => 'Preparation & Service of 60-Day Notice w/ AB Exempt',
        '7_14_day_notice'                 => 'Preparation & Service of 7 & 14 Day Notice',
        '90_day_notice'                   => 'Preparation & Service of 90-Day Notice',
        '90_day_section8_notice'          => 'Preparation & Service of 90-Day Section 8 Notice',
        'forcible_detainer_notice'        => 'Preparation & Service of Forcible Detainer Notice',
        'change_terms_of_tenancy_notice'  => 'Preparation & Service of Notice of Change of Terms of Tenancy',
        'attorney_letters'                => 'Preparation of Attorney Letters',
        'third_party_claim'               => 'Preparing & Filing Third Party Claim',
        'jury_trial_prep'                 => 'Jury Trial Preparation',
        'jury_trial_retainer'             => 'Jury Trial Retainer (after 1st appearance)',
    ];
    return $map[$key] ?? ucwords(str_replace('_', ' ', $key));
}

// --- Response ---
$result = [
    'base'       => $base,
    'amount_adj' => $amt_adj,
    'extras'     => $extras_total,
    'total'      => $total,
    'formatted'  => '$' . number_format($total, 2) . '+',
    'line_items' => $line_items,
];

<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;

class ChartOfAccountsController extends Controller
{
    //
    public function index()
    {
        // For demonstration purposes, we're using a hardcoded chart of accounts structure.
        $chartOfAccounts = [
            // ──────────────────────────────────────────────
            // ASSETS
            // ──────────────────────────────────────────────
            (object) [
                'category' => 'Assets',
                'code'     => '1000',
                'description' => 'Asset',
                'types' => [
                    (object) [
                        'name' => 'Bank & Cash',
                        'code' => '1100',
                        'type' => 'Bank',
                        'accounts' => [
                            (object) ['id' => 1,  'name' => 'ZB Bank (USD)',      'code' => '1101', 'type' => 'Bank',              'locked' => false],
                            (object) ['id' => 2,  'name' => 'ZB Bank (ZiG)',      'code' => '1102', 'type' => 'Bank',              'locked' => false],
                            (object) ['id' => 3,  'name' => 'Petty Cash',         'code' => '1103', 'type' => 'Cash',              'locked' => false],
                            (object) ['id' => 4,  'name' => 'Undeposited Funds',  'code' => '1104', 'type' => 'Undeposited Funds', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Receivables',
                        'code' => '1200',
                        'type' => 'Accounts Receivable',
                        'accounts' => [
                            (object) ['id' => 5,  'name' => 'Accounts Receivables', 'code' => '1201', 'type' => 'A/R', 'locked' => true],
                        ],
                    ],
                    (object) [
                        'name' => 'Prepayments & Advances',
                        'code' => '1300',
                        'type' => 'Advances',
                        'accounts' => [
                            (object) ['id' => 6,  'name' => 'Prepaid Expenses',  'code' => '1301', 'type' => 'Prepayments', 'locked' => false],
                            (object) ['id' => 7,  'name' => 'Supplier Deposits', 'code' => '1302', 'type' => 'Prepayments', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Fixed Assets',
                        'code' => '1400',
                        'type' => 'Fixed Assets',
                        'accounts' => [
                            (object) ['id' => 8,  'name' => 'Vehicles',                        'code' => '1401', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 9,  'name' => 'IT Equipment',                    'code' => '1402', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 10, 'name' => 'Furniture',                       'code' => '1403', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 11, 'name' => 'Laboratory Equipment',            'code' => '1404', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 12, 'name' => 'Sports Equipment',                'code' => '1405', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 13, 'name' => 'Equipment – Kitchen/Canteen',     'code' => '1406', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 14, 'name' => 'Equipment – Security Systems',   'code' => '1407', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 15, 'name' => 'Equipment – Generators & Solar', 'code' => '1408', 'type' => 'Fixed Assets', 'locked' => false],
                            (object) ['id' => 16, 'name' => 'Land',                            'code' => '1409', 'type' => 'Fixed Assets', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Accumulated Depreciation (Contra)',
                        'code' => '1500',
                        'type' => 'ADC',
                        'accounts' => [
                            (object) ['id' => 17, 'name' => 'Vehicles',                        'code' => '1501', 'type' => 'Contra Asset', 'locked' => false],
                            (object) ['id' => 18, 'name' => 'IT Equipment',                    'code' => '1502', 'type' => 'Contra Asset', 'locked' => false],
                            (object) ['id' => 19, 'name' => 'Furniture',                       'code' => '1503', 'type' => 'Contra Asset', 'locked' => false],
                            (object) ['id' => 20, 'name' => 'Laboratory Equipment',            'code' => '1504', 'type' => 'Contra Asset', 'locked' => false],
                            (object) ['id' => 21, 'name' => 'Sports Equipment',                'code' => '1505', 'type' => 'Contra Asset', 'locked' => false],
                            (object) ['id' => 22, 'name' => 'Equipment – Kitchen/Canteen',     'code' => '1506', 'type' => 'Contra Asset', 'locked' => false],
                            (object) ['id' => 23, 'name' => 'Equipment – Security Systems',   'code' => '1507', 'type' => 'Contra Asset', 'locked' => false],
                            (object) ['id' => 24, 'name' => 'Equipment – Generators & Solar', 'code' => '1508', 'type' => 'Contra Asset', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Current Assets',
                        'code' => '1600',
                        'type' => 'Current Assets',
                        'accounts' => [],
                    ],
                ],
            ],

            // ──────────────────────────────────────────────
            // LIABILITIES
            // ──────────────────────────────────────────────
            (object) [
                'category'    => 'Liabilities',
                'code'        => '2000',
                'description' => 'Liability',
                'types' => [
                    (object) [
                        'name' => 'Current Liabilities',
                        'code' => '2000',
                        'type' => 'Accounts Payable',
                        'accounts' => [
                            (object) ['id' => 25, 'name' => 'Accounts Payable',       'code' => '2001', 'type' => 'A/P',                 'locked' => true],
                            (object) ['id' => 26, 'name' => 'Accrued Expenses',       'code' => '2002', 'type' => 'Accrued Liabilities',  'locked' => false],
                            (object) ['id' => 27, 'name' => 'Third Party Transfers',  'code' => '2003', 'type' => 'Current Liability',    'locked' => false],
                            (object) ['id' => 28, 'name' => 'Tax Payable',            'code' => '2004', 'type' => 'Current Liability',    'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Unearned Revenue',
                        'code' => '2500',
                        'type' => 'Deferred Revenue',
                        'accounts' => [
                            (object) ['id' => 29, 'name' => 'Unearned Income', 'code' => '2501', 'type' => 'Deferred Revenue', 'locked' => false],
                            (object) ['id' => 30, 'name' => 'Deferred Costs',  'code' => '2502', 'type' => 'Deferred Revenue', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Short Term Loans',
                        'code' => '2600',
                        'type' => 'Short Term Liability',
                        'accounts' => [
                            (object) ['id' => 31, 'name' => 'Bank Loan', 'code' => '2601', 'type' => 'Short Term Liability', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name'     => 'Non-Current Liabilities',
                        'code'     => '2800',
                        'type'     => 'Long Term Liability',
                        'accounts' => [],
                    ],
                ],
            ],

            // ──────────────────────────────────────────────
            // EQUITY
            // ──────────────────────────────────────────────
            (object) [
                'category'    => 'Equity',
                'code'        => '3000',
                'description' => 'Equity',
                'types' => [
                    (object) [
                        'name' => 'Equity',
                        'code' => '3000',
                        'type' => 'Equity',
                        'accounts' => [
                            (object) ['id' => 32, 'name' => 'Opening Estimated Equity', 'code' => '3001', 'type' => 'Equity', 'locked' => false],
                            (object) ['id' => 33, 'name' => 'Retained Earnings',        'code' => '3002', 'type' => 'Equity', 'locked' => true],
                            (object) ['id' => 34, 'name' => 'Other Earnings',           'code' => '3003', 'type' => 'Equity', 'locked' => false],
                            (object) ['id' => 35, 'name' => 'Capital & Accumulated',    'code' => '3004', 'type' => 'Equity', 'locked' => false],
                        ],
                    ],
                ],
            ],

            // ──────────────────────────────────────────────
            // INCOME
            // ──────────────────────────────────────────────
            (object) [
                'category'    => 'Income',
                'code'        => '4000',
                'description' => 'Income',
                'types' => [
                    (object) [
                        'name' => 'Tuition Income',
                        'code' => '4100',
                        'type' => 'Income',
                        'accounts' => [
                            (object) ['id' => 36, 'name' => 'Tuition Fees (USD)', 'code' => '4101', 'type' => 'Income', 'locked' => false],
                            (object) ['id' => 37, 'name' => 'Tuition Fees (ZiG)', 'code' => '4102', 'type' => 'Income', 'locked' => false],
                            (object) ['id' => 38, 'name' => 'Trading Fee',        'code' => '4103', 'type' => 'Income', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Boarding Income',
                        'code' => '4200',
                        'type' => 'Income',
                        'accounts' => [
                            (object) ['id' => 39, 'name' => 'Boarding Fees',    'code' => '4201', 'type' => 'Income', 'locked' => false],
                            (object) ['id' => 40, 'name' => 'VAT Net',          'code' => '4202', 'type' => 'Income', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Lump Sum Income',
                        'code' => '4300',
                        'type' => 'Various Income',
                        'accounts' => [
                            (object) ['id' => 41, 'name' => 'Government Grant',    'code' => '4301', 'type' => 'Income', 'locked' => false],
                            (object) ['id' => 42, 'name' => 'Funding Grants',      'code' => '4302', 'type' => 'Income', 'locked' => false],
                            (object) ['id' => 43, 'name' => 'Donation Income',     'code' => '4303', 'type' => 'Income', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Other Income',
                        'code' => '4900',
                        'type' => 'Income',
                        'accounts' => [
                            (object) ['id' => 44, 'name' => 'Different Income',    'code' => '4901', 'type' => 'Income', 'locked' => false],
                            (object) ['id' => 45, 'name' => 'Insurance Receipts',  'code' => '4902', 'type' => 'Income', 'locked' => false],
                            (object) ['id' => 46, 'name' => 'Miscellaneous Income','code' => '4903', 'type' => 'Income', 'locked' => false],
                        ],
                    ],
                ],
            ],

            // ──────────────────────────────────────────────
            // EXPENSES
            // ──────────────────────────────────────────────
            (object) [
                'category'    => 'Expenses',
                'code'        => '5000',
                'description' => 'Expense',
                'types' => [
                    (object) [
                        'name' => 'Administrative Expenses',
                        'code' => '5100',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 47, 'name' => 'Printing & Stationery',    'code' => '5101', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 48, 'name' => 'Office Supplies',          'code' => '5102', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 49, 'name' => 'Software Subscriptions',   'code' => '5103', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 50, 'name' => 'Satellite Entertainment',  'code' => '5104', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Utilities',
                        'code' => '5200',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 51, 'name' => 'Electricity',   'code' => '5201', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 52, 'name' => 'Water',         'code' => '5202', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 53, 'name' => 'Internet',      'code' => '5203', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 54, 'name' => 'Telephone',     'code' => '5204', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Insurance',
                        'code' => '5300',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 55, 'name' => 'Fuel',                  'code' => '5301', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 56, 'name' => 'Maintenance & Repairs', 'code' => '5302', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 57, 'name' => 'Vehicle Insurance',     'code' => '5303', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 58, 'name' => 'Building Insurance',    'code' => '5304', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Staff Costs',
                        'code' => '5400',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 59, 'name' => 'Salaries', 'code' => '5401', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Cleaning Expenses',
                        'code' => '5500',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 60, 'name' => 'Cleaning Supplies', 'code' => '5501', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 61, 'name' => 'Cleaning Services', 'code' => '5502', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Academic Expenses',
                        'code' => '5600',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 62, 'name' => 'Teaching Aids',   'code' => '5601', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 63, 'name' => 'Stationery',      'code' => '5602', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 64, 'name' => 'Book Printing',   'code' => '5603', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 65, 'name' => 'Exam Fees',       'code' => '5604', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Sports & Extracurricular Activities',
                        'code' => '5700',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 66, 'name' => 'Sports Activities',        'code' => '5701', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 67, 'name' => 'Extracurricular Programs', 'code' => '5702', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 68, 'name' => 'Tournament Fees',          'code' => '5703', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Boarding Expenses',
                        'code' => '5800',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 69, 'name' => 'Boarding Meals',          'code' => '5801', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 70, 'name' => 'Boarding Accommodation',  'code' => '5802', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 71, 'name' => 'Boarding Supplies',       'code' => '5803', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                    (object) [
                        'name' => 'Admin Salaries',
                        'code' => '5900',
                        'type' => 'Expense',
                        'accounts' => [
                            (object) ['id' => 72, 'name' => 'Admin Staff Salary',    'code' => '5901', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 73, 'name' => 'Academic Staff Salary', 'code' => '5902', 'type' => 'Expense', 'locked' => false],
                            (object) ['id' => 74, 'name' => 'Security & Catering',   'code' => '5903', 'type' => 'Expense', 'locked' => false],
                        ],
                    ],
                ],
            ],

        ];

        $assetsTypes = (object)[
            (object) ['id' => '1', 'name' => 'Bank & Cash'],
            (object) ['id' => '2', 'name' => 'Receivables'],
            (object) ['id' => '3', 'name' => 'Prepayments & Advances'],
            (object) ['id' => '4', 'name' => 'Fixed Assets'],
            (object) ['id' => '5', 'name' => 'Accumulated Depreciation (Contra)'],
            (object) ['id' => '6', 'name' => 'Other Current Assets'],
        ];

        $liabilitiesTypes = (object)[
            (object) ['id' => '1', 'name' => 'Current Liabilities'],
            (object) ['id' => '2', 'name' => 'Unearned Revenue'],
            (object) ['id' => '3', 'name' => 'Short Term Loans'],
            (object) ['id' => '4', 'name' => 'Non-Current Liabilities'],
        ];


        $incomeTypes = (object)[
            (object) ['id' => '1', 'name' => 'Academic Income'],
            (object) ['id' => '2', 'name' => 'Commercial Income'],
            (object) ['id' => '3', 'name' => 'Other Income'],
        ];

        $expensesTypes = (object)[
            (object) ['id' => '1', 'name' => 'Administrative Expenses'],
            (object) ['id' => '2', 'name' => 'Utilities'],
            (object) ['id' => '3', 'name' => 'Operations'],
            (object) ['id' => '4', 'name' => 'Staff Costs'],
            (object) ['id' => '5', 'name' => 'Academic Expenses'],
            (object) ['id' => '6', 'name' => 'Other Expenses'],
            (object) ['id' => '7', 'name' => 'Sports & Extracurricular Activities'],
            (object) ['id' => '8', 'name' => 'Boarding Expenses'],
        ];
        return view('dashboard.chartofaccounts.index', compact('chartOfAccounts', 'expensesTypes', 'incomeTypes', 'liabilitiesTypes', 'assetsTypes'));
    }
}

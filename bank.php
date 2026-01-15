<?php
include 'classes/Account.php';
include 'classes/Customer.php';

// Accounts
$accounts = [
    new Account("21002275", "Checking", - 2000),
    new Account("26374739", "Savings", 5800),
    new Account("28346501", "Payroll", 15230),
    new Account("20983215", "Investment", 250000)
];

// Customer Name
$customer = new Customer("DERIC", "CANLAS", $accounts);
?>

<!-- HTML Part -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DSC BANKS</title>
    <link rel="stylesheet" href="styles.css"> <!-- CSS link -->

</head>
<body>
    <div class="container">
        <h1>
            D.S.C 
            <img src="Logo.png" alt="Bank Logo" class="bank-logo"> <!-- Logo -->

            FINANCIAL 
        </h1>
        
        <!-- Customer Name -->
        <div class="customer-info">
            <strong>NAME: <?php echo $customer->getFullName(); ?></strong>
        </div>
        
        <!-- Accounts Table -->
        <table>
            <thead>
                <tr>
                    <th>ACCOUNT NUMBER</th>
                    <th>ACCOUNT TYPE</th>
                    <th>BALANCE</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customer->getAccounts() as $account): ?>
                <tr>
                    <td class="account-number"><?php echo $account->getNumber(); ?></td>
                    <td><?php echo $account->getType(); ?></td>
                    <td class="<?php echo ($account->getBalance() >= 0) ? 'positive' : 'negative'; ?>">
                        <?php 
                        if ($account->getBalance() >= 0) {
                            echo '₱ ' . number_format($account->getBalance());
                        } else {
                            echo '₱ -' . number_format(abs($account->getBalance()));
                        }
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
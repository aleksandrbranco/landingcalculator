<?php
if (isset($_POST['calculate'])) {
    $loanAmount = $_POST['loanAmount'];
    $interestRate = $_POST['interestRate'];
    $loanTerm = $_POST['loanTerm'];

    $monthlyInterestRate = ($interestRate / 100) / 12;
    $numberOfPayments = $loanTerm * 12;

    if ($monthlyInterestRate > 0) {
        $monthlyPayment = $loanAmount * ($monthlyInterestRate * pow(1 + $monthlyInterestRate, $numberOfPayments)) / (pow(1 + $monthlyInterestRate, $numberOfPayments) - 1);
    } else {
        $monthlyPayment = $loanAmount / $numberOfPayments;
    }

    $totalRepayment = $monthlyPayment * $numberOfPayments;
    $totalInterest = $totalRepayment - $loanAmount;

    echo "<div class='results-box'>";
    echo "<h3>Results</h3>";
    echo "<p>Monthly Payment: $" . number_format($monthlyPayment, 2) . "</p>";
    echo "<p>Total Repayment: $" . number_format($totalRepayment, 2) . "</p>";
    echo "<p>Total Interest: $" . number_format($totalInterest, 2) . "</p>";
    echo "</div>";
}
?>
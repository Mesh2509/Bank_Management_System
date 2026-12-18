<?php 
require_once __DIR__ . '/db_helpers.php';
function setBalance($amount,$process,$accountNo)
{
	$array = q("select * from userAccounts where accountNo = ?", 's', $accountNo);
	$row = $array->fetch_assoc();
	if ($process == 'credit') 
	{
		$balance = $row['balance'] + (float)$amount;
		return q("update userAccounts set balance = ? where accountNo = ?", 'ss', (string)$balance, $accountNo);
	}else
	{
		$balance = $row['balance'] - (float)$amount;
		return q("update userAccounts set balance = ? where accountNo = ?", 'ss', (string)$balance, $accountNo);
	}
}
function setOtherBalance($amount,$process,$accountNo)
{
	$array = q("select * from otheraccounts where accountNo = ?", 's', $accountNo);
	$row = $array->fetch_assoc();
	if ($process == 'credit') 
	{
		$balance = $row['balance'] + (float)$amount;
		return q("update otheraccounts set balance = ? where accountNo = ?", 'ss', (string)$balance, $accountNo);
	}else
	{
		$balance = $row['balance'] - (float)$amount;
		return q("update otheraccounts set balance = ? where accountNo = ?", 'ss', (string)$balance, $accountNo);
	}
}
function makeTransaction($action,$amount,$other)
{
	if ($action == 'transfer')
	{
		return q("insert into transaction (action,debit,other,userId) values (?,?,?,?)", 'ssss', 'transfer', (string)$amount, (string)$other, (string)$_SESSION['userId']);
	}
	if ($action == 'withdraw')
	{
		return q("insert into transaction (action,debit,other,userId) values (?,?,?,?)", 'ssss', 'withdraw', (string)$amount, (string)$other, (string)$_SESSION['userId']);
		
	}
	if ($action == 'deposit')
	{
		return q("insert into transaction (action,credit,other,userId) values (?,?,?,?)", 'ssss', 'deposit', (string)$amount, (string)$other, (string)$_SESSION['userId']);
		
	}
}
function makeTransactionCashier($action,$amount,$other,$userId)
{
	if ($action == 'transfer')
	{
		return q("insert into transaction (action,debit,other,userId) values (?,?,?,?)", 'ssss', 'transfer', (string)$amount, (string)$other, (string)$userId);
	}
	if ($action == 'withdraw')
	{
		return q("insert into transaction (action,debit,other,userId) values (?,?,?,?)", 'ssss', 'withdraw', (string)$amount, (string)$other, (string)$userId);
		
	}
	if ($action == 'deposit')
	{
		return q("insert into transaction (action,credit,other,userId) values (?,?,?,?)", 'ssss', 'deposit', (string)$amount, (string)$other, (string)$userId);
		
	}
}
 ?>
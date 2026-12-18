<?php
// Shared database helpers. All SQL that touches user input goes through q(),
// which uses prepared statements so input is never concatenated into a query.

function db()
{
	static $con = null;
	if ($con === null) {
		$con = new mysqli('localhost', 'root', '', 'mybank');
		$con->set_charset('utf8mb4');
	}
	return $con;
}

// Run a prepared statement. $types is a mysqli bind string such as "ss".
// Returns a mysqli_result for SELECT, true for a successful write, false on error.
function q($sql, $types = '', ...$params)
{
	$st = db()->prepare($sql);
	if (!$st) {
		return false;
	}
	if ($types !== '') {
		$st->bind_param($types, ...$params);
	}
	if (!$st->execute()) {
		return false;
	}
	$res = $st->get_result();
	return $res !== false ? $res : true;
}

// Look up a user by email and check the password against its stored hash.
// $table is a fixed literal from the callers below, never user input.
// Returns the row without its password hash, or false.
function check_login($table, $email, $pass, $type = null)
{
	$res = q("select * from `$table` where email = ?", 's', $email);
	if (!$res || $res === true) {
		return false;
	}
	while ($row = $res->fetch_assoc()) {
		if ($type !== null && $row['type'] !== $type) {
			continue;
		}
		if (password_verify($pass, $row['password'])) {
			unset($row['password']);
			return $row;
		}
	}
	return false;
}

// Start a session for a successful login and avoid session fixation.
function start_login_session()
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	session_regenerate_id(true);
}

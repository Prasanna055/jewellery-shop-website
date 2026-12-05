<?php
declare(strict_types=1);

function handle_auth_action(string $action, PDO $pdo): bool
{
    switch ($action) {
        case 'login': {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $statement = $pdo->prepare('SELECT id, password_hash, is_active, role FROM users WHERE email = ? LIMIT 1');
            $statement->execute([$email]);
            $row = $statement->fetch();
            if (!$row || !$row['is_active'] || !password_verify((string) ($_POST['password'] ?? ''), $row['password_hash'])) {
                throw new DomainException('Email or password is incorrect.');
            }
            if ((string) ($_POST['next'] ?? '') === 'admin' && $row['role'] !== 'admin') {
                throw new DomainException('This account does not have staff access.');
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $row['id'];
            $_SESSION['_last_activity'] = time();
            unset($_SESSION['_csrf']);
            if (!empty($_POST['remember'])) {
                $remember_until = time() + AUREA_SESSION_REMEMBER;
                $_SESSION['_remember_until'] = $remember_until;
                $cookie = session_get_cookie_params();
                setcookie(session_name(), session_id(), [
                    'expires' => $remember_until,
                    'path' => $cookie['path'] !== '' ? $cookie['path'] : '/',
                    'domain' => $cookie['domain'],
                    'secure' => (bool) $cookie['secure'],
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            } else {
                unset($_SESSION['_remember_until']);
            }
            merge_guest_wishlist($pdo, (int) $row['id']);
            flash('success', 'Welcome back to Aurea.');
            if ($row['role'] === 'admin') {
                redirect(page_url('admin'));
            }
            redirect(auth_next_url(page_url('account')));
        }
        case 'staff-register': {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $code = trim((string) ($_POST['staff_code'] ?? ''));
            $config = require __DIR__ . '/../config/database.php';
            if (!hash_equals((string) $config['staff_invite_code'], $code)) {
                throw new DomainException('That staff invite code is not valid.');
            }
            if (mb_strlen($name) < 2 || mb_strlen($name) > 80 || mb_strlen($email) > 160 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new DomainException('Enter a valid name and email address.');
            }
            if (strlen($password) < 10) {
                throw new DomainException('Choose a password with at least 10 characters.');
            }
            $statement = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
            try {
                $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            } catch (PDOException $error) {
                if ($error->getCode() === '23000') {
                    throw new DomainException('An account already exists for that email.');
                }
                throw $error;
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['_last_activity'] = time();
            unset($_SESSION['_csrf']);
            merge_guest_wishlist($pdo, (int) $_SESSION['user_id']);
            flash('success', 'Your staff account is ready.');
            redirect(page_url('admin'));
        }
        case 'register': {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            if (mb_strlen($name) < 2 || mb_strlen($name) > 80 || mb_strlen($email) > 160 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new DomainException('Enter a valid name and email address.');
            }
            if (strlen($password) < 10) {
                throw new DomainException('Choose a password with at least 10 characters.');
            }
            $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            try {
                $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            } catch (PDOException $error) {
                if ($error->getCode() === '23000') {
                    throw new DomainException('An account already exists for that email.');
                }
                throw $error;
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['_last_activity'] = time();
            unset($_SESSION['_csrf']);
            merge_guest_wishlist($pdo, (int) $_SESSION['user_id']);
            flash('success', 'Your Aurea account is ready.');
            redirect(auth_next_url(page_url('account')));
        }
        case 'logout':
            $kept_returns = $_SESSION['_returns'] ?? [];
            $_SESSION = [];
            if ($kept_returns) {
                $_SESSION['_returns'] = $kept_returns;
            }
            session_regenerate_id(true);
            flash('success', 'You have signed out.');
            redirect(page_url('home'));
        case 'save-profile': {
            $user = require_login();
            $name = trim((string) ($_POST['name'] ?? ''));
            $phone = trim((string) ($_POST['phone'] ?? ''));
            if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
                throw new DomainException('Enter a name between 2 and 80 characters.');
            }
            if ($phone !== '') {
                $digits = strlen((string) preg_replace('/\D+/', '', $phone));
                if (mb_strlen($phone) > 30 || !preg_match('/^[0-9+\-() ]+$/', $phone) || $digits < 7 || $digits > 15) {
                    throw new DomainException('Enter a valid phone number with 7 to 15 digits.');
                }
            }
            $pdo->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?')->execute([$name, $phone, (int) $user['id']]);
            flash('success', 'Your profile has been saved.');
            redirect(page_url('account'));
        }
        case 'subscribe': {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new DomainException('Enter a valid email address.');
            }
            $pdo->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)')->execute([$email]);
            flash('success', 'You are on the atelier list.');
            redirect(local_return_url((string) ($_POST['return_to'] ?? ''), page_url('home')));
        }
        default:
            return false;
    }
    return true;
}

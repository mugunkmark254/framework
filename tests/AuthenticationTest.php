<?php

declare(strict_types=1);

namespace Taydence\Tests;

use PHPUnit\Framework\TestCase;
use Taydence\Auth\Authenticator;
use Taydence\Database\Connection;
use Taydence\Database\Database;

final class AuthenticationTest extends TestCase
{
    public function testLogoutInvalidatesAuthenticationAndPreservesOtherSessionData(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        session_id('taydence-auth-' . bin2hex(random_bytes(8)));
        $this->assertTrue(session_start());

        try {
            $_SESSION = ['cart' => ['item-1']];

            $database = new Database(new Connection(['driver' => 'sqlite']));
            $database->pdo()->exec(
                'CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT, password TEXT)'
            );
            $database->table('users')->insert([
                'email' => 'user@example.com',
                'password' => Authenticator::hashPassword('correct-password'),
            ]);

            $auth = new Authenticator($database);
            $this->assertTrue($auth->attempt('user@example.com', 'correct-password'));
            $this->assertTrue($auth->check());
            $this->assertArrayHasKey('taydence_user_id', $_SESSION);

            $sessionIdBeforeLogout = session_id();
            $auth->logout();

            $this->assertNotSame($sessionIdBeforeLogout, session_id());
            $this->assertArrayNotHasKey('taydence_user_id', $_SESSION);
            $this->assertSame(['item-1'], $_SESSION['cart']);
            $this->assertFalse($auth->check());
            $this->assertNull((new Authenticator($database))->user());
        } finally {
            $_SESSION = [];
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_destroy();
            }
            session_id('');
        }
    }


    public function testAuthenticationRejectsUsersWithoutAUsableId(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        session_id('taydence-auth-missing-id-' . bin2hex(random_bytes(8)));
        $this->assertTrue(session_start());

        try {
            $_SESSION = [];

            $database = new Database(new Connection(['driver' => 'sqlite']));
            $database->pdo()->exec(
                'CREATE TABLE users (email TEXT, password TEXT)'
            );
            $database->table('users')->insert([
                'email' => 'user@example.com',
                'password' => Authenticator::hashPassword('correct-password'),
            ]);

            $auth = new Authenticator($database);

            $this->assertFalse($auth->attempt('user@example.com', 'correct-password'));
            $this->assertArrayNotHasKey('taydence_user_id', $_SESSION);
            $this->assertFalse($auth->check());
        } finally {
            $_SESSION = [];
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_destroy();
            }
            session_id('');
        }
    }

    public function testPasswordsAreHashedAndVerified(): void
    {
        $hash = Authenticator::hashPassword('secret-password');

        $this->assertNotSame('secret-password', $hash);
        $this->assertTrue(password_verify('secret-password', $hash));
        $this->assertFalse(password_verify('wrong-password', $hash));
    }
}

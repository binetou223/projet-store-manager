<?php
class SessionManager
{

    public static function initSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function getSession(string $key)
    {
        return $_SESSION[$key] ?? null;
    }

    public static function setSession(string $key, mixed $value)
    {
        return $_SESSION[$key] = $value;
    }

    public static function unsetSession(string $key)
    {
        unset($_SESSION[$key]);
    }
    public  static function destroy_session(): void
    {
        session_unset();
        session_destroy();
    }
}

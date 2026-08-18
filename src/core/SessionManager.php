<?php
class SessionManager
{

    public  function initSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public  function getSession(string $key)
    {
        return $_SESSION[$key] ?? null;
    }

    public  function setSession(string $key, mixed $value)
    {
        return $_SESSION[$key] = $value;
    }

    public  function unsetSession(string $key)
    {
        unset($_SESSION[$key]);
    }
    public   function destroy_session(): void
    {
        session_unset();
        session_destroy();
    }
}

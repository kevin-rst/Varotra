<?php
function init_session() 
{
    if (session_status() === PHP_SESSION_NONE) 
    {
        session_start();   
    }
}
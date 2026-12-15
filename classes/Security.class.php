<?php
declare(strict_types=1);
class Security {
    public static function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
    public static function verifyCsrf(?string $token): bool {
        return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'],$token);
    }
    public static function cleanString(?string $v): string { return trim((string)$v); }
    public static function validPersonName(string $v): bool {
        return mb_strlen($v)>=2 && mb_strlen($v)<=35 && preg_match("/^[\\p{L}][\\p{L}\\p{M} '\\-]*$/u",$v)===1;
    }
    public static function validEmail(string $v): bool {
        return mb_strlen($v)<=50 && filter_var($v,FILTER_VALIDATE_EMAIL)!==false;
    }
    public static function validPassword(string $v): bool {
        return strlen($v)>=12 && strlen($v)<=32
            && preg_match('/[a-z]/',$v)===1 && preg_match('/[A-Z]/',$v)===1
            && preg_match('/[0-9]/',$v)===1 && preg_match('/[^a-zA-Z0-9]/',$v)===1;
    }
    public static function validPseudo(string $v): bool {
        return mb_strlen($v)>=3 && mb_strlen($v)<=35 && preg_match("/^[\\p{L}\\p{N}_ .'-]+$/u",$v)===1;
    }
    public static function newHumanQuestion(): string {
        $a=random_int(2,9); $b=random_int(1,9);
        $_SESSION['human_answer']=(string)($a+$b);
        return "$a + $b";
    }
    public static function verifyHuman(?string $answer): bool {
        $ok=isset($_SESSION['human_answer']) && is_string($answer) && hash_equals((string)$_SESSION['human_answer'],trim($answer));
        unset($_SESSION['human_answer']);
        return $ok;
    }
}

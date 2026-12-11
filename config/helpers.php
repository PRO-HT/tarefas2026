<?php 

// A função e()-> filtro de segurança na tela 
function e(mixed $valor): string {
    return htmlspecialchars((string)($valor ?? ""), ENT_QUOTES, "UTF-8");

}


// um post-it para guarda um recado na memoria do site!!
function flash_set(string $msg): void{
    $_SESSION["flash"] = $msg;
}

// ao ato de ler e jogar fora. ela vai nos quadro de aviso ( Lê o recado e apaga para não repetir no F5)
function flash_get(): ?string {
    $msg = $_SESSION["flash"] ?? null;

    // linha que apaga o recado do quadro
    unset($_SESSION["flash"]);

    return $msg;
}


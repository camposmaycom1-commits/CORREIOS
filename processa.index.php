<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['cpf'])) {
    $cpf_limpo = preg_replace('/[^0-9]/', '', $_POST['cpf']);
    
    $url = "https://searchapi.it.com/consulta?cpf=" . $cpf_limpo . "&token_api=7624";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode == 200 && !empty($response)) {
        $json = json_decode($response, true);

        if (isset($json['dados']) && is_array($json['dados']) && count($json['dados']) > 0) {
            $dados = $json['dados'][0];

            $cpfFormatado = $cpf_limpo;
            if (strlen($cpf_limpo) === 11) {
                $cpfFormatado = substr($cpf_limpo, 0, 3) . '.' . substr($cpf_limpo, 3, 3) . '.' . substr($cpf_limpo, 6, 3) . '-' . substr($cpf_limpo, 9, 2);
            }

            $_SESSION['usuario_cpf']        = $cpfFormatado;
            $_SESSION['usuario_nome']       = trim($dados['NOME'] ?? '');
            $_SESSION['usuario_genero']     = trim($dados['SEXO'] ?? '');
            $_SESSION['usuario_nascimento'] = trim($dados['NASC'] ?? '');

            header("Location: index2.php");
            exit();
        } else {
            die("Erro: CPF não encontrado na base de dados.");
        }
    } else {
        die("Erro: Não foi possível obter dados da API (Código: $httpCode).");
    }
} else {
    header("Location: index.html");
    exit();
}
?>
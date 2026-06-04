<?php
echo "<h2>Verificando pasta uploads</h2>";

$pasta = __DIR__ . '/uploads/';
echo "Caminho da pasta: " . $pasta . "<br>";

if (file_exists($pasta)) {
    echo "✅ Pasta existe!<br>";
    
    // Lista arquivos existentes
    $arquivos = scandir($pasta);
    $total = count($arquivos) - 2; // remove . e ..
    echo "📁 Arquivos na pasta: " . $total . "<br>";
    
    if ($total > 0) {
        echo "<ul>";
        foreach ($arquivos as $arquivo) {
            if ($arquivo != '.' && $arquivo != '..') {
                echo "<li>$arquivo</li>";
            }
        }
        echo "</ul>";
    } else {
        echo "📂 Pasta vazia (normal, vai encher quando você fizer uploads)<br>";
    }
    
    // Testar permissão de escrita
    $teste = $pasta . 'teste.txt';
    if (file_put_contents($teste, 'ok')) {
        echo "✅ Permissão de escrita OK<br>";
        unlink($teste);
    } else {
        echo "❌ Sem permissão de escrita!";
    }
} else {
    echo "❌ Pasta NÃO existe! Criando...<br>";
    mkdir($pasta, 0777, true);
    echo "✅ Pasta criada! Agora tente o upload novamente.<br>";
}
?>
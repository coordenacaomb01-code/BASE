<?php
// Teste simplificado do botão editar orçamentos
echo "<h1>TESTE SIMPLES - BOTÃO EDITAR ORÇAMENTOS</h1>";

// Verificar se podemos acessar diretamente a URL
echo "<h2>Teste 1: Verificar se a URL funciona</h2>";
echo '<iframe src="http://localhost:8080/Sistema/public/comercial/orcamentos" width="100%" height="400" style="border: 1px solid #ccc;"></iframe>';

echo "<h2>Teste 2: Links diretos</h2>";
echo '<p><a href="http://localhost:8080/Sistema/public/comercial/orcamentos/edit/1" target="_blank" style="background: #ff6b35; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">🔧 TESTAR EDITAR ORÇAMENTO ID 1</a></p>';
echo '<p><a href="http://localhost:8080/Sistema/public/comercial/orcamentos/edit/2" target="_blank" style="background: #ff6b35; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">🔧 TESTAR EDITAR ORÇAMENTO ID 2</a></p>';

echo "<h2>Teste 3: Formulário de teste</h2>";
echo '<form action="http://localhost:8080/Sistema/public/comercial/orcamentos/edit/1" method="GET" target="_blank">';
echo '<button type="submit" style="background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">🚀 ENVIAR VIA FORMULÁRIO</button>';
echo '</form>';

echo "<h2>Teste 4: JavaScript AJAX</h2>";
echo '<button onclick="testarAjax()" style="background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">🧪 TESTAR VIA AJAX</button>';
echo '<div id="resultado-ajax" style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px; display: none;"></div>';
?>

<script>
function testarAjax() {
    const url = 'http://localhost:8080/Sistema/public/comercial/orcamentos/edit/1';
    const div = document.getElementById('resultado-ajax');
    
    div.style.display = 'block';
    div.innerHTML = '⏳ Testando...';
    
    fetch(url)
        .then(response => {
            console.log('Status:', response.status);
            console.log('Headers:', response.headers);
            
            if (response.ok) {
                return response.text();
            } else {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
        })
        .then(html => {
            if (html.includes('Editar Orçamento') || html.includes('edit')) {
                div.innerHTML = '✅ <strong>SUCESSO!</strong> A página de edição foi carregada corretamente.';
                div.style.background = '#d4edda';
                div.style.color = '#155724';
            } else {
                div.innerHTML = '⚠️ <strong>ATENÇÃO:</strong> Página carregou mas pode não ser a correta.<br>Primeiro 200 chars: ' + html.substring(0, 200);
                div.style.background = '#fff3cd';
                div.style.color = '#856404';
            }
        })
        .catch(error => {
            div.innerHTML = '❌ <strong>ERRO:</strong> ' + error.message;
            div.style.background = '#f8d7da';
            div.style.color = '#721c24';
        });
}
</script>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
</style>
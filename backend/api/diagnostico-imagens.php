<!DOCTYPE html>
<html>
<head>
    <title>Diagnóstico de Imagens</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #4CAF50; color: white; }
        img { max-width: 100px; max-height: 100px; border: 1px solid #ddd; }
        .status { padding: 5px 10px; border-radius: 4px; font-size: 12px; }
        .ok { background: #4CAF50; color: white; }
        .error { background: #f44336; color: white; }
        .warning { background: #ff9800; color: white; }
        pre { background: #f0f0f0; padding: 10px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Diagnóstico de Imagens - Plataforma de Venda</h1>

        <?php
        require_once '../config/config.php';
        require_once '../config/database.php';

        try {
            $database = new Database();
            $db = $database->getConnection();

            // Info do diretório
            $uploadDir = dirname(dirname(__DIR__)) . '/frontend/uploads/imagens';
            echo "<h2>📁 Diretório de Upload</h2>";
            echo "<pre>";
            echo "Caminho: $uploadDir\n";
            echo "Existe: " . (is_dir($uploadDir) ? "✅ SIM" : "❌ NÃO") . "\n";
            echo "Escrita: " . (is_writable($uploadDir) ? "✅ SIM" : "❌ NÃO") . "\n";

            if (is_dir($uploadDir)) {
                $files = array_diff(scandir($uploadDir), ['.', '..']);
                echo "Arquivos: " . count($files) . "\n";
                foreach ($files as $file) {
                    echo " - $file\n";
                }
            }
            echo "</pre>";

            // Produtos
            echo "<h2>📦 Produtos</h2>";
            $query = "SELECT id, nome, imagem, criado_em FROM produtos ORDER BY id DESC LIMIT 20";
            $stmt = $db->query($query);
            $produtos = $stmt->fetchAll();

            if (count($produtos) > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Nome</th><th>Imagem (DB)</th><th>Normalizada</th><th>Preview</th><th>Status</th></tr>";

                foreach ($produtos as $p) {
                    $imagem_db = $p['imagem'] ?? '';
                    $imagem_normalizada = $imagem_db;

                    // Aplicar mesma lógica de normalização
                    if (!empty($imagem_normalizada)) {
                        if (!str_starts_with($imagem_normalizada, '/') && !str_starts_with($imagem_normalizada, 'http')) {
                            $imagem_normalizada = '/frontend/uploads/imagens/' . $imagem_normalizada;
                        }
                        elseif (str_starts_with($imagem_normalizada, '/uploads/imagens/')) {
                            $imagem_normalizada = str_replace('/uploads/imagens/', '/frontend/uploads/imagens/', $imagem_normalizada);
                        }
                    }

                    $status = empty($imagem_db) ? '<span class="status warning">SEM IMAGEM</span>' : '<span class="status ok">OK</span>';

                    echo "<tr>";
                    echo "<td>{$p['id']}</td>";
                    echo "<td>" . htmlspecialchars($p['nome']) . "</td>";
                    echo "<td><code>" . htmlspecialchars($imagem_db) . "</code></td>";
                    echo "<td><code>" . htmlspecialchars($imagem_normalizada) . "</code></td>";
                    echo "<td>";
                    if (!empty($imagem_normalizada)) {
                        echo "<img src='/plataforma-de-venda/frontend{$imagem_normalizada}' onerror='this.src=\"data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27100%27 height=%27100%27%3E%3Crect fill=%27%23f44336%27 width=%27100%27 height=%27100%27/%3E%3Ctext fill=%27white%27 x=%2750%25%27 y=%2750%25%27 text-anchor=%27middle%27 dominant-baseline=%27middle%27%3EERRO%3C/text%3E%3C/svg%3E\"'>";
                    }
                    echo "</td>";
                    echo "<td>$status</td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "<p>Nenhum produto cadastrado.</p>";
            }

            // Serviços
            echo "<h2>🛠️ Serviços</h2>";
            $query2 = "SELECT id, nome, imagem, criado_em FROM servicos ORDER BY id DESC LIMIT 20";
            $stmt2 = $db->query($query2);
            $servicos = $stmt2->fetchAll();

            if (count($servicos) > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Nome</th><th>Imagem (DB)</th><th>Normalizada</th><th>Preview</th><th>Status</th></tr>";

                foreach ($servicos as $s) {
                    $imagem_db = $s['imagem'] ?? '';
                    $imagem_normalizada = $imagem_db;

                    if (!empty($imagem_normalizada)) {
                        if (!str_starts_with($imagem_normalizada, '/') && !str_starts_with($imagem_normalizada, 'http')) {
                            $imagem_normalizada = '/frontend/uploads/imagens/' . $imagem_normalizada;
                        }
                        elseif (str_starts_with($imagem_normalizada, '/uploads/imagens/')) {
                            $imagem_normalizada = str_replace('/uploads/imagens/', '/frontend/uploads/imagens/', $imagem_normalizada);
                        }
                    }

                    $status = empty($imagem_db) ? '<span class="status warning">SEM IMAGEM</span>' : '<span class="status ok">OK</span>';

                    echo "<tr>";
                    echo "<td>{$s['id']}</td>";
                    echo "<td>" . htmlspecialchars($s['nome']) . "</td>";
                    echo "<td><code>" . htmlspecialchars($imagem_db) . "</code></td>";
                    echo "<td><code>" . htmlspecialchars($imagem_normalizada) . "</code></td>";
                    echo "<td>";
                    if (!empty($imagem_normalizada)) {
                        echo "<img src='/plataforma-de-venda/frontend{$imagem_normalizada}' onerror='this.src=\"data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%27100%27 height=%27100%27%3E%3Crect fill=%27%23f44336%27 width=%27100%27 height=%27100%27/%3E%3Ctext fill=%27white%27 x=%2750%25%27 y=%2750%25%27 text-anchor=%27middle%27 dominant-baseline=%27middle%27%3EERRO%3C/text%3E%3C/svg%3E\"'>";
                    }
                    echo "</td>";
                    echo "<td>$status</td>";
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "<p>Nenhum serviço cadastrado.</p>";
            }

        } catch (Exception $e) {
            echo "<div style='background: #f44336; color: white; padding: 15px; border-radius: 4px;'>";
            echo "<strong>ERRO:</strong> " . htmlspecialchars($e->getMessage());
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>

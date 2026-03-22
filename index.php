<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão | Escritório</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1e293b; /* Grafite Profissional */
            --accent-color: #c29d0b;  /* Dourado Elegante */
            --bg-body: #f1f5f9;      /* Cinza muito claro */
            --text-main: #334155;    /* Cinza escuro para leitura */
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Inter', sans-serif; 
            color: var(--text-main);
        }

        /* Navbar elegante */
        .navbar { 
            background-color: var(--primary-color) !important; 
            border-bottom: 3px solid var(--accent-color);
            padding: 1rem 0;
        }
        .navbar-brand { font-weight: 600; letter-spacing: 1px; color: #fff !important; }

        /* Cards com bordas suaves */
        .card { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); 
            background: #ffffff;
        }
        .card-title { color: var(--primary-color); font-weight: 600; }

        /* Inputs e Botões */
        .form-control { 
            border: 1px solid #e2e8f0; 
            border-radius: 8px; 
            padding: 10px;
        }
        .form-control:focus { border-color: var(--accent-color); box-shadow: none; }
        
       .btn-primary { 
    background-color: #1e293b !important; /* Cor Grafite */
    border: none; 
    color: #ffffff !important; /* Texto Branco */
    border-radius: 8px; 
    font-weight: 600;
}

        .btn-primary:hover { background-color: #0f172a; transform: translateY(-1px); }

        /* Tabela Estilizada */
        .table { border-collapse: separate; border-spacing: 0 8px; }
        .table thead th { 
            border: none; 
            color: #64748b; 
            text-transform: uppercase; 
            font-size: 0.75rem; 
            letter-spacing: 0.05em; 
        }
        .table tbody tr { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .table td { vertical-align: middle; padding: 15px; border: none; }
        .table td:first-child { border-radius: 8px 0 0 8px; }
        .table td:last-child { border-radius: 0 8px 8px 0; }

        .badge-cargo { 
            background-color: #f1f5f9; 
            color: var(--primary-color); 
            padding: 6px 12px; 
            border-radius: 20px; 
            font-size: 0.85rem;
            border: 1px solid #cbd5e1;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-5">
    <div class="container">
        <span class="navbar-brand">CORPORATE SOLUTIONS <small style="font-size: 0.6em; color: var(--accent-color);">| GESTÃO</small></span>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <!-- FORMULÁRIO -->
        <div class="col-lg-4">
            <div class="card p-4">
                <h5 class="card-title mb-4 text-center">Registrar Membro</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">NOME DO FUNCIONÁRIO</label>
                        <input type="text" name="nome" class="form-control" placeholder="Ex: Rodrigo Mendonça" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">DEPARTAMENTO / CARGO</label>
                        <input type="text" name="cargo" class="form-control" placeholder="Ex: Gestor Financeiro" required>
                    </div>
                    <button type="submit" name="cadastrar" class="btn btn-primary w-100 py-2">SALVAR REGISTRO</button>
                </form>
            </div>
        </div>

        <!-- LISTAGEM -->
        <div class="col-lg-8">
            <div class="card p-4">
                <h5 class="card-title mb-4">Quadro de Colaboradores</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>REF.</th>
                                <th>COLABORADOR</th>
                                <th>FUNÇÃO</th>
                                <th class="text-end">AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $dados = $conn->query("SELECT * FROM funcionarios");
                            while($row = $dados->fetch_assoc()){
                                echo "<tr>
                                        <td class='text-muted small'>#{$row['id']}</td>
                                        <td class='fw-bold' style='color: var(--primary-color)'>{$row['nome']}</td>
                                        <td><span class='badge-cargo'>{$row['cargo']}</span></td>
                                        <td class='text-end'>
                                            <a href='?excluir={$row['id']}' class='btn btn-sm text-danger fw-bold' style='text-decoration: none;'>Deletar</a>
                                        </td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Lógica de cadastro (igual ao anterior)
if(isset($_POST['cadastrar'])){
    $nome = $_POST['nome'];
    $cargo = $_POST['cargo'];
    $conn->query("INSERT INTO funcionarios (nome, cargo) VALUES ('$nome', '$cargo')");
    echo "<script>window.location.href='index.php';</script>";
}
// Lógica de exclusão (igual ao anterior)
if(isset($_GET['excluir'])){
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM funcionarios WHERE id=$id");
    echo "<script>window.location.href='index.php';</script>";
}
?>

</body>
</html>

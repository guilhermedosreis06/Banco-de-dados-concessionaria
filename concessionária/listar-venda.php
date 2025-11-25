<?php
include_once "config.php";
?>

<h1>Listar Venda</h1>

<?php
$sql = "
    SELECT 
        v.*,
        c.nome_cliente,
        f.nome_funcionario,
        m.nome_modelo
    FROM 
        venda v
    INNER JOIN 
        cliente c ON v.cliente_id_cliente = c.id_cliente
    INNER JOIN 
        funcionario f ON v.funcionario_id_funcionario = f.id_funcionario
    INNER JOIN 
        modelo m ON v.modelo_id_modelo = m.id_modelo
";
$res = $conn->query($sql);
$qtd = $res->num_rows;

if ($qtd > 0) {
    print "<p>Encontrou <b>$qtd</b> resultado(s).</p>";
    print "<table class='table table-bordered table-striped table-hover'>";
    print "<tr>";
    print "<th>#</th>";
    print "<th>Data</th>";
    print "<th>Valor</th>";
    print "<th>Cliente</th>";
    print "<th>Funcionário</th>";
    print "<th>Modelo</th>";
    print "<th>Ações</th>";
    print "</tr>";

    while ($row = $res->fetch_object()) {
        print "<tr>";
        print "<td>".$row->id_venda."</td>";
        print "<td>".$row->data_venda."</td>";
        print "<td>".$row->valor_venda."</td>";
        print "<td>".$row->nome_cliente."</td>";
        print "<td>".$row->nome_funcionario."</td>";
        print "<td>".$row->nome_modelo."</td>";
        print "<td><a href='?page=editar-venda&id=".$row->id_venda."'class='btn btn-sm btn-success'>Editar</a> <a href='?page=salvar-venda&acao=remover&id=".$row->id_venda."'class='btn btn-sm btn-danger' onclick='return confirm(\"Tem certeza?\")'>Remover</a></td>";
        print "</tr>";
    }

    print "</table>";
} else {
    print "<p>Nenhuma venda encontrada!</p>";
}
?>
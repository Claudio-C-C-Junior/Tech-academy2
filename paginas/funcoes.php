<?php
function formatarPreco($preco)
{
    return "R$ " . number_format($preco, 2, ",", ".");
}
function buscarCategoria($produtos, $categoria)
{
    $resultado = [];
    foreach ($produtos as $produto) {
        if ($produto["categoria"] == $categoria) {
            $resultado[] = $produto;
        }
    }
    return $resultado;
}
function buscarTipo($produtos, $tipo)
{
    $resultado = [];
    foreach ($produtos as $produto) {
        if ($produto["tipo"] == $tipo) {
            $resultado[] = $produto;
        }
    }
    return $resultado;
}
function buscarPorId($produtos, $id)
{
    foreach ($produtos as $produto) {
        if ($produto["id"] == $id) {
            return $produto;
        }
    }
    return null;
}
function buscarProduto($produtos, $texto)
{
    $resultado = [];
    foreach ($produtos as $produto) {
        if (stripos($produto["nome"], $texto) !== false) {
            $resultado[] = $produto;
        }
    }
    return $resultado;
}
function produtosAcimaDe($produtos, $valor)
{
    $resultado = [];
    foreach ($produtos as $produto) {
        if ($produto["preco"] > $valor) {
            $resultado[] = $produto;
        }
    }
    return $resultado;
}
function listaValida($produtos)
{
    if (empty($produtos)) {
        return false;
    }
    foreach ($produtos as $produto) {
        if ($produto["preco"] < 0) {
            return false;
        }
    }
    return true;
}
function buscarProdutosPorCategoria($conexao, $idCategoria)
{
    $sql = "SELECT * FROM produtos WHERE id_categoria = $idCategoria";
    return $conexao->query($sql);
}
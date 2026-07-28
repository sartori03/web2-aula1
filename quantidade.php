<!DOCTYPE html>
    <html lang="pt">
    <body>
        <form action="">
                <label for="">Preço</label>
                <input type='number' name='preço'>
                <label for="">Quantidade</label>
                <input type='number' name='quantidade'>
                <input type='submit'>
        </form> 

        <?php
        $Preço = $_GET['preço'];
        $Quantidade = $_GET['quantidade'];
        $Total = $Preço * $Quantidade;
        echo "Preço: $Preço<br>";
        echo "Quantidade: $Quantidade<br>";
        echo "Total: $Total";
    ?>

    </body>
    </html>
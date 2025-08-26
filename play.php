<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogo da Memória</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="play.js"></script>

</head>

<body>
    
    <h1 class="rosa">Jogo da Memória</h1>
    
<div class="grid">
        <?php
        $imagens = [
            "Raposa.png",
            "Elefante.png",
            "Ovelha.png",
            "Girafa.png",
            "Capivara.png",
            "Tigre.png",
            "Leão.png",
            "Panda.png"
        ];

        $cartas = array_merge($imagens, $imagens); // Duplica as imagens
        shuffle($cartas); // Embaralha todas

        foreach ($cartas as $imagem) {
            $nome = pathinfo($imagem, PATHINFO_FILENAME); // Ex: "Raposa"
            echo "<div class='card' data-value='$nome'></div>";
        }
        ?>
    </div>


    <script>
        const cards = document.querySelectorAll('.card');
        const checkEndGame = () =>{
            const disabledCards = document.querySelectorAll('.disabled-card');

            if(disabledCards.length === 16){
                alert('Fim de Jogo!!');
            }      
        }
        let flippedCards = [];

        cards.forEach(card => {
            card.addEventListener('click', () => {
                if (flippedCards.length < 2 &&! card.classList.contains('flipped')) {
                    card.classList.add('flipped');
                    card.innerHTML = `<img src="${card.dataset.value}.png" alt="${card.dataset.value}">`;
                    flippedCards.push(card);

                    if (flippedCards.length === 2) {
                        setTimeout(() => {
                            if (flippedCards[0].dataset.value === flippedCards[1].dataset.value) {
                                 flippedCards.forEach(c => c.classList.add('disabled-card'));
                                 checkEndGame();
                            } else {
                                flippedCards.forEach(c => {
                                    c.classList.remove('flipped');
                                    c.innerHTML = '';
                                });
                            }
                            flippedCards = [];
                        }, 500);
                    }
                }
            });
        });

    </script>

<form>
<input class="botão" type="submit" onclick="location.reload()" value="Recarregar Página">
</form>

</body>
</html>
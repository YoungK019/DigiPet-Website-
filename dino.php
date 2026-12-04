<?php
// Dino Game Page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chrome Dino Game</title>

    <style>

        body{
            font-family:'Courier New', Courier, monospace;
            text-align:center;
        }

        #board{
            background-color: lightgray;
            border-bottom:1px solid black;
        }

        .home-button{
            margin-top:20px;
            padding:10px 20px;
            font-size:16px;
            cursor:pointer;
            background-color:#4CAF50;
            color:white;
            border:none;
            border-radius:5px;
        }

        .home-button:hover{
            background-color:#45a049;
        }

    </style>
</head>
<body>

    <h1>Chrome Dino Game</h1>

    <canvas id="board"></canvas>

    <br><br>

    <a href="field.php">
        <button type="button" class="home-button">
            Return Home
        </button>
    </a>

    <script>

    // Board
    let board;
    let boardWidth = 900;
    let boardHeight = 400;
    let context;

    // Dino
    let dinoWidth = 85;
    let dinoHeight = 94;
    let dinoX = 50;
    let dinoY = boardHeight - dinoHeight;
    let dinoImg;

    // Cactus
    let cactusArray = [];

    let cactus1width = 30;
    let cactus2width = 65;
    let cactus3width = 90;

    let cactusHeight = 65;
    let cactusX = 700;
    let cactusY = boardHeight - cactusHeight;

    let cactus1Img;
    let cactus2Img;
    let cactus3Img;

    // Physics
    let velocityX = -6;
    let velocityY = 0;
    let gravity = 0.4;

    let gameOver = false;
    let score = 0;

    let gameOverImg;
    let resetImg;

    let dino = {
        x: dinoX,
        y: dinoY,
        width: dinoWidth,
        height: dinoHeight
    };

    window.onload = function(){

        board = document.getElementById("board");
        board.width = boardWidth;
        board.height = boardHeight;

        context = board.getContext("2d");

        dinoImg = new Image();
        dinoImg.src = "./img/dino.png";

        cactus1Img = new Image();
        cactus1Img.src = "./img/cactus1.png";

        cactus2Img = new Image();
        cactus2Img.src = "./img/cactus2.png";

        cactus3Img = new Image();
        cactus3Img.src = "./img/cactus3.png";

        gameOverImg = new Image();
        gameOverImg.onload = drawGameOver;
        gameOverImg.src = "./img/game-over.png";

        resetImg = new Image();
        resetImg.onload = drawGameOver;
        resetImg.src = "./img/reset.png";

        requestAnimationFrame(update);

        setInterval(generateCactus, 1000);

        document.addEventListener("keydown", jump);

        board.addEventListener("click", handleResetClick);
        board.addEventListener("mousemove", updateResetCursor);
    };

    function update(){

        requestAnimationFrame(update);

        if(gameOver){
            return;
        }

        context.clearRect(0, 0, board.width, board.height);

        velocityY += gravity;

        dino.y = Math.min(dino.y + velocityY, dinoY);

        if(dinoImg.complete){
            context.drawImage(
                dinoImg,
                dino.x,
                dino.y,
                dino.width,
                dino.height
            );
        }

        for(let i = 0; i < cactusArray.length; i++){

            let cactus = cactusArray[i];

            cactus.x += velocityX;

            if(cactus.img.complete){

                context.drawImage(
                    cactus.img,
                    cactus.x,
                    cactus.y,
                    cactus.width,
                    cactus.height
                );

                if(detectCollision(dino, cactus)){

                    gameOver = true;

                    dinoImg.src = "./img/dino-dead.png";
                }
            }
        }

        context.fillStyle = "black";
        context.font = "20px courier";

        score++;

        context.fillText(
            "Score: " + score,
            5,
            20
        );

        if(gameOver){
            drawGameOver();
        }
    }

    function jump(e){

        if(gameOver){
            return;
        }

        if(
            (e.code == "Space" || e.code == "ArrowUp")
            && dino.y == dinoY
        ){
            velocityY = -10;
        }
    }

    function generateCactus(){

        if(gameOver){
            return;
        }

        let cactus = {
            img:null,
            x:cactusX,
            y:cactusY,
            width:null,
            height:cactusHeight
        };

        let chance = Math.random();

        if(chance < 0.10){

            cactus.img = cactus3Img;
            cactus.width = cactus3width;

        }
        else if(chance < 0.40){

            cactus.img = cactus2Img;
            cactus.width = cactus2width;

        }
        else if(chance < 0.90){

            cactus.img = cactus1Img;
            cactus.width = cactus1width;

        }
        else{
            return;
        }

        cactusArray.push(cactus);

        if(cactusArray.length > 5){
            cactusArray.shift();
        }
    }

    function detectCollision(d, c){

        return d.x < c.x + c.width &&
               d.x + d.width > c.x &&
               d.y < c.y + c.height &&
               d.y + d.height > c.y;
    }

    function drawGameOver(){

        if(
            !gameOver ||
            !gameOverImg.complete
        ){
            return;
        }

        let x =
            (board.width - gameOverImg.width) / 2;

        let y =
            (board.height - gameOverImg.height) / 4;

        context.drawImage(
            gameOverImg,
            x,
            y
        );
    }

    function handleResetClick(){

        if(!gameOver){
            return;
        }

        gameOver = false;
        score = 0;
        velocityY = 0;

        cactusArray = [];

        dino.y = dinoY;

        dinoImg.src = "./img/dino.png";
    }

    function updateResetCursor(){
        board.style.cursor =
            gameOver ? "pointer" : "default";
    }

    </script>

</body>
</html>
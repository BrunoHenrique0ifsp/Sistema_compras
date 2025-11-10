<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Carrossel de Produtos</title>
<style>

.carrossel-container {
    background-color: white;
    width: 100vh;
    height: 30vh;
    border-radius: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-left: 50vh;
}

.carrossel {
    display: flex;
    transition: transform 0.5s ease-in-out;
    
}

.carrossel img {
    width: 600px;
    height: 250px;
    object-fit: contain;
}

.seta {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    font-size: 40px;
    color: gray;
    cursor: pointer;
    user-select: none;
    opacity: 0.6;
}

.seta:hover {
    opacity: 1;
}

.seta.esquerda {
    left: 20px;
}

.seta.direita {
    right: 20px;
}

.indicadores {
    position: absolute;
    bottom: 10px;
    display: flex;
    gap: 10px;
}

.indicadores .dot {
    width: 12px;
    height: 12px;
    background-color: #000;
    border-radius: 50%;
    opacity: 0.3;
    cursor: pointer;
    transition: 0.3s;
}

.indicadores .dot.ativo {
    opacity: 1;
}
</style>
</head>
<body>

<div class="carrossel-container">
    <span class="seta esquerda" onclick="mudarImagem(-1)">&#8592;</span>

    <div class="carrossel" id="carrossel">
        <img src="img/fundo.png" alt="">
        <img src="img/fundo.png" alt="">
        <img src="img/fundo.png" alt="">
    </div>

    <span class="seta direita" onclick="mudarImagem(1)">&#8594;</span>

    <div class="indicadores" id="indicadores"></div>
</div>

<script>
const carrossel = document.getElementById("carrossel");
const imagens = carrossel.querySelectorAll("img");
const total = imagens.length;
let indice = 0;

const indicadores = document.getElementById("indicadores");

// cria bolinhas
for (let i = 0; i < total; i++) {
    const dot = document.createElement("div");
    dot.classList.add("dot");
    if (i === 0) dot.classList.add("ativo");
    dot.addEventListener("click", () => irParaImagem(i));
    indicadores.appendChild(dot);
}

function mudarImagem(direcao) {
    indice = (indice + direcao + total) % total;
    atualizarCarrossel();
}

function irParaImagem(i) {
    indice = i;
    atualizarCarrossel();
}

function atualizarCarrossel() {
    carrossel.style.transform = `translateX(${-indice * 600}px)`;
    document.querySelectorAll(".dot").forEach((d, i) => {
        d.classList.toggle("ativo", i === indice);
    });
}
</script>

</body>
</html>

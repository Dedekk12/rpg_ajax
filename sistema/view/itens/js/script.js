const urlBase = document.getElementById("confUrlBase").dataset.urlBase;
const selTipo = document.getElementById("selTipo");
const container = document.getElementById("container-card");



alterCardAsync();
function alterCardAsync() {
    container.innerHTML = "";

    //adquirindo tipo
    const tipo = document.getElementById("selTipo").value;
    const url =
        urlBase + "/api/item_cards_model.php?tipo=" + tipo;

    //Realiza a requisição AJAX - Forma assíncrona
    var xhttp = new XMLHttpRequest();
    xhttp.open("GET", url);

    xhttp.onload = function () {
        //console.log("Após resposta");
        var json = xhttp.responseText;

        var dados = JSON.parse(json);

        criarCard(dados.nome,dados.descricao, urlBase + dados.image);

    }

    xhttp.send();
    console.log("Após o envio da requisição!");


}


function criarCard(nome, descricao, img) {
    var card = document.createElement("div");

    card.innerHTML = `        
<div class="card mt-5" style="width: 18rem;" id="divCard">
<img src="`+ img + `" class="card-img-top" alt="..." id="cardImg">
<div class="card-body" id="cardBody">
<h5 class="card-title" id="cardTitle">Modelo de item generico</h5>
<ul class="list-group list-group-flush">
<li class="list-group-item">Nome: ` + nome + `</li>
<li class="list-group-item">Descrição : ` + descricao + ` </li>
</ul>
</div>`;

    container.appendChild(card);
}



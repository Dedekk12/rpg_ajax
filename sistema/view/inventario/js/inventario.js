const urlBase = document.querySelector("#confUrlBase").dataset.urlBase;
const quantidade = document.querySelector("#quantidade");
const selItem = document.querySelector("#selItem");

function listarItemAsync() {
    //Limpar as opções do select de disciplinas
    selItem.innerHTML = "";
    //Criar um opção vazia
    criarOption(0, "---SELECIONE UM ITEM---")
    //Recebe o tipo do item selecionado
    const selTipo = document.querySelector("#selTipo");
    const tipo = selTipo.value;
    console.log(tipo);
    //Recuperar o ID previamente selecionado - a implementar
    //Realiza a requisição AJAX - Forma assíncrona
    const url = urlBase + "api/listar_itens.php?tipo=" + tipo;
    console.log(url);
    var xhttp = new XMLHttpRequest;
    xhttp.open("GET", url);
    //Função callback - será chamada quando chegar a resposta do servidor
    xhttp.onload = function(){
        var json = xhttp.responseText
 //Criar as options a partir do JSON recebido
        var itens = JSON.parse(json);
        itens.forEach(i => {
            criarOption(i.id, i.nome)
        });
    }
    
   xhttp.send();

}

function inserirItemAsync(){
    
    //obter id personagem
    const idPerso = document.getElementsByName("personagem")[0].value;
    console.log("Personagem: " + idPerso.value);
    //obter dados do item (item + quantidade)
    const qtd = document.getElementsByName("quantidade")[0].value;
    const forca = document.getElementsByName("forca")[0].value;
    const idItem = selItem.value;
    // console.log("Item QUantidade: " + qtd);
    // console.log("ID Item: " + selItem.value);
    //fazer a insercao

    const dados = new FormData();
    dados.append("idPerso", idPerso);
    dados.append("qtd", qtd);
    dados.append("idItem", idItem);
    const url = urlBase + "api/salvar_itens.php";

    const xhttp = new XMLHttpRequest;
    xhttp.open("POST", url);

    xhttp.onload = function(){
        var resposta = xhttp.responseText;
        console.log(resposta);

        if(resposta != "") {
            // divMsgErro.innerText = "";
            divMsgErro.innerHTML = resposta;
            divMsgErro.style.display = "block";
        } else
            window.location = urlBase + "view/inventario/listar.php?id=" + idPerso + "&forca=" + forca;
    }

    xhttp.send(dados)
}

function criarOption(id, descricao, idSelecionada=-1) {

    var option = document.createElement("option");
    option.value = id;
    option.innerHTML = descricao;
    option.style = "color: black;";

    if (id == idSelecionada)
        option.selected = true;

    selItem.appendChild(option);

}
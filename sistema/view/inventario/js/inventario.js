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
    // console.log(tipo);
    //Recuperar o ID previamente selecionado - a implementar
    //Realiza a requisição AJAX - Forma assíncrona
    const url = urlBase + "api/listar_itens.php?tipo=" + tipo;
    // console.log(url);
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

function criarOption(id, descricao, idSelecionada=-1) {

    var option = document.createElement("option");
    option.value = id;
    option.innerHTML = descricao;
    option.style = "color: black;";

    if (id == idSelecionada)
        option.selected = true;

    selItem.appendChild(option);

}
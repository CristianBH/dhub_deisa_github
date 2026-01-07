var meses_abr = ['No Disponible', 'ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
var meses = ['No Disponible', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
$(document).ready(function(){
    $.get("https://datahunter.cl/sistema/lib/modulos/reserva/modulo.php?idfuncion=10", function(data, status){
        $('#uf_hidden').val(data);
        var formatiado = (new Intl.NumberFormat('de-DE').format(data));
        $('#uf_text').html('UF: <b>'+formatiado+'</b>');
    });
    datos_session();

    setInterval(function(){
        var user_id = sessionStorage.getItem("user_id");
        if(user_id===null){
            top.location.href="login";
        }
    },6000);
});
function envio_mobysuite_cambio_estado(id_bien, estado, bloqueo=false){
    var id_permitido_prueba = [5258, 5259, 5260, 5261, 5262, 5263, 5264, 5265, 5266];
    id_bien = parseInt(id_bien);
    if (id_permitido_prueba.includes(id_bien)) {
        var datos = {
            "id": id_bien, //id bien
            "bloqueado": bloqueo, // true/false
            "estado_unidad": estado // Opciones las que guardamos en BD: REVISION,DISPONIBLE,RESERVADO,PROMESADO,ESCRITURADO,POSTVENTA,ENTREGADO
        }
        $.ajax({
            type: 'POST',
            url: 'https://dhub.cl/deisa_qa/API/mobysuite/gestion-estados',
            data: datos,
            dataType: 'json',
            success: function(a){
                
            },
            error: function(a){
                
            }
        });
    }
    
}
function datos_session(){
    var user_id = sessionStorage.getItem("user_id");
    var user_id_tipo_usuario = sessionStorage.getItem("user_id_tipo_usuario");
    var user_tipo_usuario_nombre = sessionStorage.getItem("user_tipo_usuario_nombre");
    var user_nombre = sessionStorage.getItem("user_nombre");
    var user_apellido_materno = sessionStorage.getItem("user_apellido_materno");
    var user_apellido_paterno = sessionStorage.getItem("user_apellido_paterno");
    var user_email = sessionStorage.getItem("user_email");
    var user_usuario = sessionStorage.getItem("user_usuario");

    if(user_id===null){
        top.location.href="login";
    }else{
        $('#nombre_session').html(user_nombre+' '+user_apellido_paterno);
        $('#tipo_session').html(user_tipo_usuario_nombre);

        switch(user_id_tipo_usuario){
            case '1':
                $('.item_broker').hide();
                $('.item_admin').show();
            break;
            case '2':
                $('.item_admin').hide();
                $('.item_broker').show();
            break;
            case '3':
                $('.item_admin').hide();
                $('.item_broker').show();
            break;
        }
    }
}
function roundN(num){
    return (parseFloat(num)).toLocaleString('es',{maximumFractionDigits: 2});
} 
function formatNumber(num) {
    if (!num || num == 'NaN') return '-';
    if (num == 'Infinity') return '&#x221e;';
    num = num.toString().replace(/\$|\,/g, '');
    if (isNaN(num))
        num = "0";
    sign = (num == (num = Math.abs(num)));
    num = Math.floor(num * 100 + 0.50000000001);
    cents = num % 100;
    num = Math.floor(num / 100).toString();
    if (cents < 10)
        cents = "0" + cents;
    for (var i = 0; i < Math.floor((num.length - (1 + i)) / 3) ; i++)
        num = num.substring(0, num.length - (4 * i + 3)) + '.' + num.substring(num.length - (4 * i + 3));
    return (((sign) ? '' : '-') + num );
}
function number_format(num){
    return (new Intl.NumberFormat('de-DE').format(num));
}
function format_month(mes){
    if(parseInt(mes)<10){
        return '0'+mes;
    }else{
        return mes;
    }
}
function format_fecha(fecha){
    if(fecha){
        var f = fecha.split('-');
        return f[2]+'-'+f[1]+'-'+f[0];
    }else{
        return '0000-00-00';
    }
    
}
function get_periodos(fecha_fin){
    var a = fecha_fin.split('-');
    fecha_fin = a[0]+'-'+a[1]+'-15';

    var etiquetas_num = []; 
    var etiquetas_nom = []; 
    for(var i=0;i<12;i++){
        var f = new Date(fecha_fin);
        f.setMonth(f.getMonth() - i);
        etiquetas_num.unshift(f.getFullYear()+'-'+ format_month(f.getMonth()+1));
        etiquetas_nom.unshift(meses_abr[(f.getMonth()+1)]+'-'+f.getFullYear());
    }
    return {
        etiquetas_num: etiquetas_num,
        etiquetas_nom: etiquetas_nom
    };
}
function get_meta(ano_eval, mes_eval, metas){
    for(var i=0;i<metas.length;i++){
        if((metas[i].ano == ano_eval) && (metas[i].mes == mes_eval)){
            return metas[i].cantidad;
        }
    }
    return 0;
}
function get_prom_res(ano_eval, mes_eval, listado){
    if(listado[ano_eval]){
        if(listado[ano_eval][mes_eval]){
            return listado[ano_eval][mes_eval];
        }else{
            return 0;
        }
    }else{
        return 0;
    }
}
function formatoUF(monto) {
    return parseFloat(monto).toFixed(2).replace('.', ",").replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
}
function duplicado_tipologia(obj_tipologia, array_tipologias){
    for(var i=0;i<array_tipologias.length;i++){
        if((obj_tipologia.tipologia == array_tipologias[i].tipologia) && (obj_tipologia.sup_util == array_tipologias[i].sup_util) && (obj_tipologia.orientacion == array_tipologias[i].orientacion) && (retorna_columna(obj_tipologia.numeto_depto) == retorna_columna(array_tipologias[i].numeto_depto))){
            return i;
        }
    }
    return -1;
}
function retorna_columna(num){
    var sep = num.toString().split('')
    switch(num.toString().length){
        case 1:
            return num;
        break;
        case 2:
            return parseInt(sep[1]);
        break;
        case 3:
            return parseInt( sep[1].toString() + sep[2].toString() );
        break;
        case 4:
            return parseInt( sep[2].toString() + sep[3].toString() );
        break;
        default:
            return num;
        break;
    }
}
// get colors array from the string
function getChartColorsArray(chartId) {
    if (document.getElementById(chartId) !== null) {
        var colors = document.getElementById(chartId).getAttribute("data-colors");
        colors = JSON.parse(colors);
        return colors.map(function (value) {
            var newValue = value.replace(" ", "");
            if (newValue.indexOf(",") === -1) {
                var color = getComputedStyle(document.documentElement).getPropertyValue(newValue);
                if (color) return color;
                else return newValue;;
            } else {
                var val = value.split(',');
                if (val.length == 2) {
                    var rgbaColor = getComputedStyle(document.documentElement).getPropertyValue(val[0]);
                    rgbaColor = "rgba(" + rgbaColor + "," + val[1] + ")";
                    return rgbaColor;
                } else {
                    return newValue;
                }
            }
        });
    }
}

function msg(texto, tipo){
    switch(tipo){
        case 'success':
            var color = 'bg-success';
        break;
        case 'error':
            var color = 'bg-danger';
        break;
        case 'warning':
            var color = 'bg-warning';
        break;
        default:
            var color = 'bg-success';
        break;
    }
    Toastify({
        text: texto,
        className: color,  
        duration: 3000,
        newWindow: true,
        close: true,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        stopOnFocus: true, // Prevents dismissing of toast on hover
        onClick: function(){} // Callback after click
    }).showToast();
}
var choicesExamples;
var global_choice;
function init_choice_select(){
    choicesExamples = document.querySelectorAll("[data-choices]");
    Array.from(choicesExamples).forEach(function (item) {
        var choiceData = {};
        var isChoicesVal = item.attributes;
        if (isChoicesVal["data-choices-groups"]) {
            choiceData.placeholderValue = "This is a placeholder set in the config";
        }
        if (isChoicesVal["data-choices-search-false"]) {
            choiceData.searchEnabled = false;
        }
        if (isChoicesVal["data-choices-search-true"]) {
            choiceData.searchEnabled = true;
        }
        if (isChoicesVal["data-choices-removeItem"]) {
            choiceData.removeItemButton = true;
        }
        if (isChoicesVal["data-choices-sorting-false"]) {
            choiceData.shouldSort = false;
        }
        if (isChoicesVal["data-choices-sorting-true"]) {
            choiceData.shouldSort = true;
        }
        if (isChoicesVal["data-choices-multiple-remove"]) {
            choiceData.removeItemButton = true;
        }
        if (isChoicesVal["data-choices-limit"]) {
            choiceData.maxItemCount = isChoicesVal["data-choices-limit"].value.toString();
        }
        if (isChoicesVal["data-choices-limit"]) {
            choiceData.maxItemCount = isChoicesVal["data-choices-limit"].value.toString();
        }
        if (isChoicesVal["data-choices-editItem-true"]) {
            choiceData.maxItemCount = true;
        }
        if (isChoicesVal["data-choices-editItem-false"]) {
            choiceData.maxItemCount = false;
        }
        if (isChoicesVal["data-choices-text-unique-true"]) {
            choiceData.duplicateItemsAllowed = false;
        }
        if (isChoicesVal["data-choices-text-disabled-true"]) {
            choiceData.addItems = false;
        }
        isChoicesVal["data-choices-text-disabled-true"] ? global_choice= new Choices(item, choiceData).disable() : global_choice=new Choices(item, choiceData);
    });
}
function justNumbers(e){
    var keynum = window.event ? window.event.keyCode : e.which;
    if((keynum == 8) || (keynum == 46)){
        return true;
    }else{
        return /\d/.test(String.fromCharCode(keynum));
    }
}

function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : event.keyCode
    if (charCode == 46){
        var inputValue = $("#floor").val();
        var count = (inputValue.match(/'.'/g) || []).length;
        if(count<1){
            if (inputValue.indexOf('.') < 1){
                return true;
            }
            return false;
        }else{
            return false;
        }
    }
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)){
        return false;
    }
    return true;
}

function revisarDigito( dvr ){
    dv = dvr + ""
    if ( dv != '0' && dv != '1' && dv != '2' && dv != '3' && dv != '4' && dv != '5' && dv != '6' && dv != '7' && dv != '8' && dv != '9' && dv != 'k'  && dv != 'K'){
        msg('Debe ingresar un digito verificador válido', 'error');
        window.document.form1.rut.focus();
        window.document.form1.rut.select();
        return false;
    }
    return true;
}

function revisarDigito2(crut,div){
    largo = crut.length;
    if ( largo < 2 ){
        //error("Debe ingresar el rut completo");
        msg('Debe ingresar el RUT completo', 'error');
        $('#'+div).focus();
        $('#'+div).select();
        return false;
    }
    if ( largo > 2 )
        rut = crut.substring(0, largo - 1);
    else
        rut = crut.charAt(0);
    dv = crut.charAt(largo-1);
    revisarDigito( dv );

    if ( rut == null || dv == null )
        return 0;

    var dvr = '0';
    suma = 0;
    mul  = 2;

    for (i= rut.length -1 ; i >= 0; i--){
        suma = suma + rut.charAt(i) * mul;
        if (mul == 7)
            mul = 2;
        else
            mul++;
    }
    res = suma % 11;
    if (res==1)
        dvr = 'k';
    else if (res==0)
        dvr = '0';
    else
    {
        dvi = 11-res;
        dvr = dvi + ""
    }
    if ( dvr != dv.toLowerCase() ){
        //error("EL rut es incorrecto");
        msg('EL RUT es incorrecto', 'error');
        $('#'+div).focus();
        $('#'+div).select();
        return false
    }

    return true
}

function Rut(texto,div){
    var tmpstr = "";
    for ( i=0; i < texto.length ; i++ )
        if ( texto.charAt(i) != ' ' && texto.charAt(i) != '.' && texto.charAt(i) != '-' )
            tmpstr = tmpstr + texto.charAt(i);
    texto = tmpstr;
    largo = texto.length;

    if ( largo < 2 ){
        //error("Debe ingresar el rut completo");
        msg('Debe ingresar el RUT completo', 'error');
        $('#'+div).focus();
        $('#'+div).select();
        return false;
    }

    for (i=0; i < largo ; i++ ){
        if ( texto.charAt(i) !="0" && texto.charAt(i) != "1" && texto.charAt(i) !="2" && texto.charAt(i) != "3" && texto.charAt(i) != "4" && texto.charAt(i) !="5" && texto.charAt(i) != "6" && texto.charAt(i) != "7" && texto.charAt(i) !="8" && texto.charAt(i) != "9" && texto.charAt(i) !="k" && texto.charAt(i) != "K" ){
            //error("El valor ingresado no corresponde a un R.U.T valido");
            msg('El valor ingresado no corresponde a un RUT válido', 'error');
            $('#'+div).focus();
            $('#'+div).select();
            return false;
        }
    }

    var invertido = "";
    for ( i=(largo-1),j=0; i>=0; i--,j++ )
        invertido = invertido + texto.charAt(i);
    var dtexto = "";
    dtexto = dtexto + invertido.charAt(0);
    dtexto = dtexto + '-';
    cnt = 0;

    for ( i=1,j=2; i<largo; i++,j++ ){
        //alert("i=[" + i + "] j=[" + j +"]" );
        if ( cnt == 3 ){
            dtexto = dtexto + '.';
            j++;
            dtexto = dtexto + invertido.charAt(i);
            cnt = 1;
        }else{
            dtexto = dtexto + invertido.charAt(i);
            cnt++;
        }
    }

    invertido = "";
    for ( i=(dtexto.length-1),j=0; i>=0; i--,j++ )
        invertido = invertido + dtexto.charAt(i);

    $('#'+div).val(invertido.toUpperCase());

    if ( revisarDigito2(texto,div) )
        return true;

    return false;
}

function validarEmail(valor) {
    var estado = 0;
    if (/^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i.test(valor)){
        estado=0;
    } else {
        estado=1;
    }

    return estado;
}
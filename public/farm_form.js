async function on_select_governorate() {
    var e = document.getElementById("selectcity");
    var v = document.getElementById("selectvillage");
    var f = document.getElementById("selectgovernorate");
    var gov_value = f.value;
    //alert("Please select");
    $.ajaxSetup({
        headers: {
'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
}

});


await $.ajax({
type: 'POST',
// make sure you respect the same origin policy with this url:
// http://en.wikipedia.org/wiki/Same_origin_policy
url: 'http://127.0.0.1:8000/city',
data: {
'filter': gov_value,
'ca$libri': 'no$libri' // <-- the $ sign in the parameter name seems unusual, I would avoid it
},
success: function(msg){

var data = msg.data;
e.innerHTML='';     // <= going inside the data itself
$.each(data, function(i, data){
 e.innerHTML+= `<option value=${data.id}>${data.name}</option>`
});
e.innerHTML+="  <option value=-1>__</option>";
document.getElementById("selectcity").selectedIndex = j=0;

},async:true
});
$.ajaxSetup({
        headers: {
'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
}

});


await $.ajax({
type: 'POST',
// make sure you respect the same origin policy with this url:
// http://en.wikipedia.org/wiki/Same_origin_policy
url: 'http://127.0.0.1:8000/village',
data: {
'filter': e.value,
'ca$libri': 'no$libri' // <-- the $ sign in the parameter name seems unusual, I would avoid it
},
success: function(msg){

var data = msg.data;
//console.log(data);
v.innerHTML='';     // <= going inside the data itself
$.each(data, function(i, data){
 //console.log(data);
 v.innerHTML+= `<option value=${data.id}>${data.name}</option>`
});
v.innerHTML+="  <option value=-1>__</option>";
document.getElementById("selectvillage").selectedIndex = j=0;

}
});
 data={

 }
 if(v.value!=-1  && v.value!=""){
    data={
        "name": "village",
        "id":v.value
    }
 }
 else if(e.value!= -1&& e.value!=""){
    data={
        "name": "city",
        "id":e.value
    }
 }
 else if(f.value!=-1 && e.value!=""){
    data={
        "name": "governorate",
        "id":f.value
    }
 }
 console.log(data);
await $.ajax({
    type: 'POST',
    // make sure you respect the same origin policy with this url:
    // http://en.wikipedia.org/wiki/Same_origin_policy
    url: 'http://127.0.0.1:8000/statistics',
    data: data,
    success: function(msg){
        console.log(msg);

    }
    });
};

async function on_select_city(){
    var e = document.getElementById("selectcity");
    var v = document.getElementById("selectvillage");

    $.ajaxSetup({
        headers: {
'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
}

});



await $.ajax({
type: 'POST',
// make sure you respect the same origin policy with this url:
// http://en.wikipedia.org/wiki/Same_origin_policy
url: 'http://127.0.0.1:8000/village',
data: {
'filter': e.value,
'ca$libri': 'no$libri' // <-- the $ sign in the parameter name seems unusual, I would avoid it
},
success: function(msg){

var data = msg.data;
v.innerHTML='';     // <= going inside the data itself
$.each(data, function(i, data){
  console.log(data);
 v.innerHTML+= `<option value=${data.id}>${data.name}</option>`
});
v.innerHTML+="  <option value=-1>__</option>";
document.getElementById("selectvillage").selectedIndex = j=0;

}
});

if(v.value!=-1  && v.value!=""){
    data={
        "name": "village",
        "id":v.value
    }
 }
 else if(e.value!=-1  && e.value!=""){
    data={
        "name": "city",
        "id":e.value
    }
 }
 console.log(data);
 if(data!=null){

      await $.ajax({
         type: 'POST',
         // make sure you respect the same origin policy with this url:
         // http://en.wikipedia.org/wiki/Same_origin_policy
         url: 'http://127.0.0.1:8000/statistics',
         data: data,
         success: function(msg){


         }
         }); 
 }



};

function select_type(f){
    if(f==='farm'){
            var l1=['sector_type','commertial_reg','num_fields','capacity_fields','num_iso'];
            for(var s  in  l1){
                console.log(l1[s]);
                document.getElementById( l1[s]).style.display='block';
            }
    }
    else{
        var l1=['sector_type','commertial_reg','num_fields','capacity_fields','num_iso'];
        for(var s  in  l1){
            document.getElementById( l1[s]).style.display='none';
        }
    }
}
function checkAe() {
    var x = document.getElementById("dav");
    var y = document.getElementById("cba");

    if (x.checked === true) {
      y.style.display = "block";
    } else {
      y.style.display = "none";
    }
  }

  function checkBe() {
    var x = document.getElementById("fav");
    var y = document.getElementById("dca");

    if (x.checked === true) {
      y.style.display = "block";
    } else {
      y.style.display = "none";
    }
  }

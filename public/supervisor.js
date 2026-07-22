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
e.innerHTML='<option value=-1>__</option>';     // <= going inside the data itself
$.each(data, function(i, data){
 e.innerHTML+= `<option value=${data.id}>${data.name}</option>`
});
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
v.innerHTML='<option value=-1>__</option>';     // <= going inside the data itself
$.each(data, function(i, data){
 v.innerHTML+= `<option value=${data.id}>${data.name}</option>`
});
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
 await $.ajax({
    type: 'POST',
    // make sure you respect the same origin policy with this url:
    // http://en.wikipedia.org/wiki/Same_origin_policy
    url: 'http://127.0.0.1:8000/statistics',
    data: data,
    success: function(msg){

        for(var key in Object.keys(msg )){
            d1=document.getElementById(Object.keys(msg )[key]);
            d1.innerHTML=msg[Object.keys(msg )[key]]
        };
    }
    });
};

async function on_select_city(){
    var e = document.getElementById("selectcity");
    var v = document.getElementById("selectvillage");
    var f = document.getElementById("selectgovernorate");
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
v.innerHTML='<option value=-1>__</option>';     // <= going inside the data itself
$.each(data, function(i, data){
  v.innerHTML+= `<option value=${data.id}>${data.name}</option>`
});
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
 else if(f.value!=-1 && e.value!=""){
    data={
        "name": "governorate",
        "id":f.value
    }
 }

      await $.ajax({
         type: 'POST',
         // make sure you respect the same origin policy with this url:
         // http://en.wikipedia.org/wiki/Same_origin_policy
         url: 'http://127.0.0.1:8000/statistics',
         data: data,
         success: function(msg){
                for(var key in Object.keys(msg )){
                    d1=document.getElementById(Object.keys(msg )[key]);
                    d1.innerHTML=msg[Object.keys(msg )[key]]
                };
               // console.log(msg);
         }
         });



};

async function on_select_village(){
    var e = document.getElementById("selectcity");
    var v = document.getElementById("selectvillage");

    $.ajaxSetup({
        headers: {
'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
}

});

if(v.value!=-1  && v.value!=""){
    data={
        "name": "village",
        "id":v.value
    }
 }
 else if(e.value!=-1  && e.value!=""){
    console.log(e.value);
    data={
        "name": "city",
        "id":e.value
    }
 }
  if(data!=null){

      await $.ajax({
         type: 'POST',
         // make sure you respect the same origin policy with this url:
         // http://en.wikipedia.org/wiki/Same_origin_policy
         url: 'http://127.0.0.1:8000/statistics',
         data: data,
         success: function(msg){

                for(var key in Object.keys(msg )){
                    d1=document.getElementById(Object.keys(msg )[key]);
                    d1.innerHTML=msg[Object.keys(msg )[key]]
                };
               // console.log(msg);
         }
         });
 }



};

const API_URL="http://127.0.0.1:8000/api";


async function saveReflection(){

const content=document.getElementById("content").value;

const mood=document.getElementById("mood").value;

const token=localStorage.getItem("token");
console.log(token);
const res=await fetch(API_URL+"/reflections",{

method:"POST",

headers:{
"Content-Type":"application/json",
"Authorization":"Bearer "+token
},

body:JSON.stringify({
content:content,
mood:mood
})

});

alert("Reflection Saved");

}

async function loadReflections(){

const token = localStorage.getItem("token");

try{

const res = await fetch(API_URL + "/reflections",{
headers:{
"Authorization":"Bearer " + token
}
});

const reflections = await res.json();

console.log("Reflections:", reflections);

let html = "";

reflections.forEach(r => {

html += `
<div style="border:1px solid #ccc;padding:10px;margin-top:10px">

<p><strong>Reflection:</strong> ${r.content}</p>
<p>Mood: ${r.mood}</p>
<p>AI Mood: ${r.ai_mood}</p>

<button onclick="editReflection(${r.id}, '${r.content}', '${r.mood}')">
Edit
</button>

<button onclick="deleteReflection(${r.id})">
Delete
</button>

</div>
`;

});

document.getElementById("reflectionList").innerHTML = html;

}catch(error){

console.error("Error loading reflections:", error);

}

}

async function deleteReflection(id){

const token = localStorage.getItem("token");

if(!confirm("Delete this reflection?")) return;

await fetch(API_URL + "/reflections/" + id,{

method:"DELETE",

headers:{
"Authorization":"Bearer " + token
}

});

loadReflections();

}

async function editReflection(id, content, mood){

const newContent = prompt("Edit reflection:", content);

if(!newContent) return;

const token = localStorage.getItem("token");

await fetch(API_URL + "/reflections/" + id,{

method:"PUT",

headers:{
"Content-Type":"application/json",
"Authorization":"Bearer " + token
},

body: JSON.stringify({
content: newContent,
mood: mood
})

});

loadReflections();

}
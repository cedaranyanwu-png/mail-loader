const form=document.getElementById("mailForm");
const modeInputs=[...document.querySelectorAll('input[name="mode"]')];
const selectedBox=document.getElementById("selectedBox"),bulkBox=document.getElementById("bulkBox");
const emails=document.getElementById("emails"),recipientFile=document.getElementById("recipientFile");
const count=document.getElementById("recipientCount"),subject=document.getElementById("subject"),body=document.getElementById("body");
const fromName=document.getElementById("fromName"),previewSubject=document.getElementById("previewSubject"),previewBody=document.getElementById("previewBody"),previewFrom=document.getElementById("previewFrom");
const attachmentInput=document.getElementById("attachmentsInput"),fileList=document.getElementById("fileList"),result=document.getElementById("result");

function parseEmails(value){return [...new Set(value.split(/[\s,;]+/).map(v=>v.trim().toLowerCase()).filter(Boolean))]}
function refreshCount(){count.textContent=parseEmails(emails.value).length}
function updateMode(){
 const mode=document.querySelector('input[name="mode"]:checked').value;
 selectedBox.classList.toggle("hidden",mode!=="selected");bulkBox.classList.toggle("hidden",mode!=="bulk");
 if(mode==="bulk") count.textContent=recipientFile.files.length?"File selected":"0";
}
modeInputs.forEach(i=>i.addEventListener("change",updateMode));emails.addEventListener("input",refreshCount);
subject.addEventListener("input",()=>previewSubject.textContent=subject.value||"Your message subject");
body.addEventListener("input",()=>previewBody.textContent=body.value||"Your email content will appear here.");
fromName.addEventListener("input",()=>previewFrom.textContent=fromName.value||"Mail-Loader Pro");
attachmentInput.addEventListener("change",()=>{
 fileList.innerHTML="";
 [...attachmentInput.files].forEach(f=>{const row=document.createElement("div");row.className="file-item";row.innerHTML="<span>"+escapeHtml(f.name)+"</span><span>"+formatBytes(f.size)+"</span>";fileList.appendChild(row)});
});
recipientFile.addEventListener("change",()=>count.textContent=recipientFile.files.length?"File selected":"0");
function escapeHtml(s){return s.replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#039;"}[c]))}
function formatBytes(n){if(n<1024)return n+" B";if(n<1048576)return (n/1024).toFixed(1)+" KB";return (n/1048576).toFixed(1)+" MB"}
form.addEventListener("submit",async e=>{
 e.preventDefault(); result.className="result";result.textContent="Sending...";
 const data=new FormData(form);
 const btn=form.querySelector("button[type=submit]");btn.disabled=true;btn.querySelector("span").textContent="Sending…";
 try{
   const res=await fetch("/api/send.php",{method:"POST",body:data});
   const json=await res.json();
   if(!res.ok||!json.success) throw new Error(json.message||"Delivery failed.");
   result.className="result success";result.textContent=json.message;
 }catch(err){result.className="result error";result.textContent=err.message}
 finally{btn.disabled=false;btn.querySelector("span").textContent="Send email"}
});
updateMode();refreshCount();

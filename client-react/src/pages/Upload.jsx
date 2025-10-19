import { useState } from "react";

export default function Upload() {
  const [file,setFile]=useState(null); const [name,setName]=useState("");
  async function submit(e){ e.preventDefault();
    const fd=new FormData(); fd.append("file",file); fd.append("name",name);
    const res=await fetch("http://127.0.0.1:8080/api/assets",{method:"POST",body:fd});
    alert(res.ok?"Uploaded":"Failed");
  }
  return (<form onSubmit={submit}>
    <input placeholder="Name" value={name} onChange={e=>setName(e.target.value)} />
    <input type="file" onChange={e=>setFile(e.target.files[0])}/>
    <button>Upload</button>
  </form>);
}

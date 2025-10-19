import { useEffect, useState } from "react";
export default function List(){
  const [items,setItems]=useState([]);
  useEffect(()=>{ fetch("http://127.0.0.1:8080/api/assets").then(r=>r.json()).then(setItems); },[]);
  return (<table><thead><tr><th>Name</th><th>Status</th><th>Version</th></tr></thead>
    <tbody>{items.map(x=><tr key={x._id}><td>{x.name}</td><td>{x.status}</td><td>{x.version}</td></tr>)}</tbody></table>);
}

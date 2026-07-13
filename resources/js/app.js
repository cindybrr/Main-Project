import './bootstrap';
import axios from "axios";
import React, { useEffect } from "react";
import axios from "axios";

export default function App() {
  useEffect(() => {
    axios.get("http://127.0.0.1:8000/api/user", {
      headers: {
        Authorization: `Bearer ${localStorage.getItem("token")}`
      }
    })
    .then(res => console.log(res.data))
    .catch(err => console.error(err));
  }, []);

  return (
    <div className="p-4">
      <h1 className="text-xl font-bold">Test API User</h1>
      <p>Buka console (F12) untuk lihat hasil axios</p>
    </div>
  );
}

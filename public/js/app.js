import { supabase } from "../../config/supabase.js";

const { data } = await supabase.auth.getSession();

if(!data.session){
  window.location.href = "/login.html";
}

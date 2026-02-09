import { supabase } from "../config/supabase.js";

export async function protectPage() {
const { data } = await supabase.auth.getSession();

if (!data.session) {
window.location.href = "/login.html";
}
}

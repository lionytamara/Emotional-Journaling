import { supabase } from "../../config/supabase.js";

export async function signIn(email, password) {
  return await supabase.auth.signInWithPassword({
    email,
    password
  });
}

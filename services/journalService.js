import { supabase } from "../../../config/supabase.js";
export async function addJournal(text,mood){
const {data:{user}}=await supabase.auth.getUser();
await supabase.from("journals").insert({user_id:user.id,text,mood});
}
export async function getJournals(){
const {data:{user}}=await supabase.auth.getUser();
const {data}=await supabase.from("journals").select().eq("user_id",user.id).order("created_at",{ascending:false});
return data||[];
}
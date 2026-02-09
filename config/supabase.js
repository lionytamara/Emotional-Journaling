import { createClient } from 'https://esm.sh/@supabase/supabase-js@2'

const supabaseUrl = 'https://PROJECT_ID.supabase.co'
const supabaseKey = 'PUBLIC_ANON_KEY'

export const supabase = createClient(supabaseUrl, supabaseKey)

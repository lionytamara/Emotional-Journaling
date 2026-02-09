import { signIn } from "../../services/userService.js";

export async function loginUser(email, password) {
  try {
    const { data, error } = await signIn(email, password);

    if (error) {
      return { success: false, message: error.message };
    }

    return { success: true, user: data.user };

  } catch (err) {
    return { success: false, message: "Unexpected error occurred" };
  }
}

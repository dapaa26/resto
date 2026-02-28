import { computed, ref } from 'vue';

type AuthUser = {
  email: string;
};

const AUTH_KEY = 'mr_auth_v1';

function loadUser(): AuthUser | null {
  try {
    const raw = localStorage.getItem(AUTH_KEY);
    if (!raw) return null;
    return JSON.parse(raw) as AuthUser;
  } catch {
    return null;
  }
}

const user = ref<AuthUser | null>(loadUser());

export function useAuth() {
  const isLoggedIn = computed(() => !!user.value);

  function login(email: string, password: string) {
    if (!email.trim() || !password.trim()) {
      throw new Error('Email dan password wajib diisi.');
    }
    const next: AuthUser = { email: email.trim() };
    user.value = next;
    localStorage.setItem(AUTH_KEY, JSON.stringify(next));
  }

  function logout() {
    user.value = null;
    localStorage.removeItem(AUTH_KEY);
  }

  return {
    user,
    isLoggedIn,
    login,
    logout
  };
}


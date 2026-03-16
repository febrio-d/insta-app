import { ref, Ref } from 'vue';
import api from '../axios';
import { useRouter } from 'vue-router';

export interface User {
  id: number;
  name: string;
  email: string;
}

const user: Ref<User | null> = ref(JSON.parse(localStorage.getItem('auth_user') || 'null'));
const token: Ref<string | null> = ref(localStorage.getItem('auth_token') || null);

export default function useAuth() {
  const router = useRouter();

  const setAuth = (userData: User, tokenData: string) => {
    user.value = userData;
    token.value = tokenData;
    localStorage.setItem('auth_user', JSON.stringify(userData));
    localStorage.setItem('auth_token', tokenData);
  };

  const clearAuth = () => {
    user.value = null;
    token.value = null;
    localStorage.removeItem('auth_user');
    localStorage.removeItem('auth_token');
  };

  const login = async (credentials: Record<string, string>) => {
    const response = await api.post('/login', credentials);
    setAuth(response.data.user, response.data.access_token);
    router.push('/');
  };

  const register = async (data: Record<string, string>) => {
    const response = await api.post('/register', data);
    setAuth(response.data.user, response.data.access_token);
    router.push('/');
  };

  const logout = async () => {
    try {
      await api.post('/logout');
    } finally {
      clearAuth();
      router.push('/login');
    }
  };

  const fetchUser = async () => {
    if (!token.value) return;
    try {
      const response = await api.get('/user');
      user.value = response.data;
      localStorage.setItem('auth_user', JSON.stringify(user.value));
    } catch (e) {
      clearAuth();
    }
  };

  return {
    user,
    token,
    login,
    register,
    logout,
    fetchUser,
  };
}

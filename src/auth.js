import api from './api'

export async function login(email, password) {
  const response = await api.post('/login', { email, password })
  localStorage.setItem('token', response.data.token) // сохраняем токен
  return response.data.user
}

export async function logout() {
  await api.post('/logout')
  localStorage.removeItem('token') // удаляем токен
}

export function getToken() {
  return localStorage.getItem('token')
}

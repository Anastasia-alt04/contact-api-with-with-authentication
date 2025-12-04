<template>
  <div class="p-4">
    <h1>Contact list</h1>

    <form @submit.prevent="addContact" class="contact-form">
      <input v-model="newContact.name" placeholder="Name" class="input-field">
      <input v-model="newContact.email" placeholder="Email" class="input-field">
      <input v-model="newContact.phone" placeholder="Phone" class="input-field">
      <button type="submit" class="add-button">Add</button>
    </form>

    <ul class="contact-list">
      <li v-for="contact in contacts" :key="contact.id" class="contact-item">
        <input v-model="contact.name" @blur="updateContact(contact)" class="input-field">
        <input v-model="contact.email" @blur="updateContact(contact)" class="input-field">
        <input v-model="contact.phone" @blur="updateContact(contact)" class="input-field">
        <button @click="deleteContact(contact.id)" class="delete-button">Delete</button>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const contacts = ref([])
const newContact = ref({ name: '', email: '', phone: '' })
const errorMessage = ref('')

async function loadContacts() {
  const res = await fetch('http://127.0.0.1:8000/api/test/contacts', {
    headers: getAuthHeaders()
  })
  if (res.ok) {
    contacts.value = await res.json()
  }
}

async function addContact() {
  const token = localStorage.getItem('token') // receive a token
  const res = await fetch('http://127.0.0.1:8000/api/test/contacts', {
    method: 'POST',
    headers: { 
      'Content-Type': 'application/json', 
      'Authorization': `Bearer ${token}` // add token
    },
    body: JSON.stringify(newContact.value)
  })
  if (res.ok) {
    newContact.value = { name: '', email: '', phone: '' }
    await loadContacts()
  }
}

async function updateContact(contact) {
  const res = await fetch(`http://127.0.0.1:8000/api/test/contacts/${contact.id}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(contact)
  })
  if (res.ok) {
    await loadContacts()
  }
}

async function deleteContact(id) {
  const res = await fetch(`http://127.0.0.1:8000/api/test/contacts/${id}`, {
    method: 'DELETE' 
  })
  if (res.ok) {
    await loadContacts()
  }
} 

onMounted(loadContacts)
</script>

<style scoped>
.p-4 {
  padding: 16px;
}

.contact-form {
  margin-bottom: 20px;
}

.input-field {
  padding: 8px;
  margin: 8px;
  width: 250px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.add-button {
  padding: 8px 12px;
  background-color: #21d327;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.contact-list {
  list-style-type: none;
  padding: 0;
}

.contact-item {
  display: flex;
  align-items: center;
  margin-bottom: 15px;
}

.delete-button {
  padding: 8px 12px;
  background-color: #ff0000;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.delete-button:hover {
  background-color: #810000;
  color:white;
}
</style>
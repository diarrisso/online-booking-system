<template>
  <AppLayout>
    <div class="container mx-auto px-4 py-8">
      <!-- Header -->
      <div class="flex justify-between items-center mb-8">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">Mes Documents Médicaux</h1>
          <p class="text-gray-600 mt-2">Gérez vos documents médicaux en toute sécurité</p>
        </div>
        <Button @click="showUploadModal = true" class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
          </svg>
          Ajouter un document
        </Button>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" v-if="statistics">
        <Card>
          <CardContent class="p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-600">Total Documents</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ statistics.total_documents }}</p>
              </div>
              <div class="p-3 bg-blue-100 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardContent class="p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-600">Ordonnances</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ statistics.by_type?.prescription || 0 }}</p>
              </div>
              <div class="p-3 bg-green-100 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardContent class="p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-600">Résultats</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ statistics.by_type?.lab_result || 0 }}</p>
              </div>
              <div class="p-3 bg-purple-100 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
              </div>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardContent class="p-6">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-600">Espace Utilisé</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ statistics.total_size_human }}</p>
              </div>
              <div class="p-3 bg-orange-100 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                </svg>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      <!-- Filters -->
      <Card class="mb-6">
        <CardContent class="p-6">
          <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
              <Input
                v-model="searchQuery"
                placeholder="Rechercher un document..."
                class="w-full"
              />
            </div>
            <div class="w-full md:w-64">
              <select
                v-model="selectedType"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option value="all">Tous les types</option>
                <option v-for="(label, key) in fileTypes" :key="key" :value="key">
                  {{ label }}
                </option>
              </select>
            </div>
            <Button @click="fetchDocuments" variant="outline">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
              </svg>
              Rechercher
            </Button>
          </div>
        </CardContent>
      </Card>

      <!-- Documents List -->
      <Card>
        <CardContent class="p-6">
          <div v-if="loading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            <p class="mt-4 text-gray-600">Chargement des documents...</p>
          </div>

          <div v-else-if="documents.data && documents.data.length > 0">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taille</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="doc in documents.data" :key="doc.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center bg-gray-100 rounded">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                          </svg>
                        </div>
                        <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900">{{ doc.title }}</div>
                          <div class="text-sm text-gray-500">{{ doc.file_name }}</div>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                        {{ doc.file_type_label }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ formatDate(doc.document_date) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ doc.file_size_human }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <Button @click="downloadDocument(doc.id)" variant="ghost" size="sm" class="mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                      </Button>
                      <Button @click="deleteDocument(doc.id)" variant="ghost" size="sm" class="text-red-600 hover:text-red-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                      </Button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex justify-between items-center">
              <div class="text-sm text-gray-700">
                Affichage de {{ documents.from }} à {{ documents.to }} sur {{ documents.total }} documents
              </div>
              <div class="flex gap-2">
                <Button
                  @click="changePage(documents.current_page - 1)"
                  :disabled="!documents.prev_page_url"
                  variant="outline"
                  size="sm"
                >
                  Précédent
                </Button>
                <Button
                  @click="changePage(documents.current_page + 1)"
                  :disabled="!documents.next_page_url"
                  variant="outline"
                  size="sm"
                >
                  Suivant
                </Button>
              </div>
            </div>
          </div>

          <div v-else class="text-center py-12">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun document</h3>
            <p class="mt-1 text-sm text-gray-500">Commencez par ajouter votre premier document médical.</p>
            <div class="mt-6">
              <Button @click="showUploadModal = true">
                Ajouter un document
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>

    <!-- Upload Modal -->
    <Dialog :open="showUploadModal" @update:open="showUploadModal = $event">
      <DialogContent class="sm:max-w-[600px]">
        <DialogHeader>
          <DialogTitle>Ajouter un document</DialogTitle>
          <DialogDescription>
            Téléchargez un document médical. Formats acceptés: PDF, JPG, PNG, DOC, DOCX (max 10MB)
          </DialogDescription>
        </DialogHeader>

        <form @submit.prevent="uploadDocument" class="space-y-6">
          <div>
            <Label for="file">Fichier *</Label>
            <Input
              id="file"
              type="file"
              @change="handleFileChange"
              accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
              required
              class="mt-1"
            />
            <p class="text-sm text-gray-500 mt-1">Taille maximale: 10MB</p>
          </div>

          <div>
            <Label for="title">Titre *</Label>
            <Input
              id="title"
              v-model="uploadForm.title"
              placeholder="Ex: Ordonnance Dr. Martin - Janvier 2025"
              required
              class="mt-1"
            />
          </div>

          <div>
            <Label for="file_type">Type de document *</Label>
            <select
              id="file_type"
              v-model="uploadForm.file_type"
              required
              class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Sélectionnez un type</option>
              <option v-for="(label, key) in fileTypes" :key="key" :value="key">
                {{ label }}
              </option>
            </select>
          </div>

          <div>
            <Label for="document_date">Date du document</Label>
            <Input
              id="document_date"
              v-model="uploadForm.document_date"
              type="date"
              class="mt-1"
            />
          </div>

          <div>
            <Label for="description">Description</Label>
            <textarea
              id="description"
              v-model="uploadForm.description"
              rows="3"
              class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Notes additionnelles sur ce document..."
            ></textarea>
          </div>

          <DialogFooter>
            <Button type="button" variant="outline" @click="showUploadModal = false">
              Annuler
            </Button>
            <Button type="submit" :disabled="uploading">
              <span v-if="uploading" class="flex items-center">
                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                Envoi en cours...
              </span>
              <span v-else>Télécharger</span>
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Card, CardContent } from '@/components/ui/card'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog'
import axios from 'axios'

const documents = ref({ data: [] })
const statistics = ref(null)
const fileTypes = ref({})
const loading = ref(false)
const uploading = ref(false)
const showUploadModal = ref(false)
const searchQuery = ref('')
const selectedType = ref('all')
const currentPage = ref(1)

const uploadForm = ref({
  file: null,
  title: '',
  description: '',
  file_type: '',
  document_date: new Date().toISOString().split('T')[0]
})

onMounted(() => {
  fetchDocuments()
  fetchStatistics()
})

watch([searchQuery, selectedType], () => {
  currentPage.value = 1
})

const fetchDocuments = async () => {
  loading.value = true
  try {
    const params = {
      page: currentPage.value,
      search: searchQuery.value,
      type: selectedType.value
    }

    const response = await axios.get('/api/documents', { params })
    documents.value = response.data.documents
    fileTypes.value = response.data.file_types
  } catch (error) {
    console.error('Error fetching documents:', error)
  } finally {
    loading.value = false
  }
}

const fetchStatistics = async () => {
  try {
    const response = await axios.get('/api/documents/statistics')
    statistics.value = response.data.statistics
  } catch (error) {
    console.error('Error fetching statistics:', error)
  }
}

const handleFileChange = (event) => {
  uploadForm.value.file = event.target.files[0]
}

const uploadDocument = async () => {
  uploading.value = true
  try {
    const formData = new FormData()
    formData.append('file', uploadForm.value.file)
    formData.append('title', uploadForm.value.title)
    formData.append('file_type', uploadForm.value.file_type)

    if (uploadForm.value.description) {
      formData.append('description', uploadForm.value.description)
    }

    if (uploadForm.value.document_date) {
      formData.append('document_date', uploadForm.value.document_date)
    }

    await axios.post('/api/documents', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    })

    showUploadModal.value = false
    resetUploadForm()
    await fetchDocuments()
    await fetchStatistics()
  } catch (error) {
    console.error('Error uploading document:', error)
    alert('Erreur lors du téléchargement du document')
  } finally {
    uploading.value = false
  }
}

const downloadDocument = async (id) => {
  try {
    const response = await axios.get(`/api/documents/${id}/download`, {
      responseType: 'blob'
    })

    const url = window.URL.createObjectURL(new Blob([response.data]))
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', response.headers['content-disposition']?.split('filename=')[1] || 'document')
    document.body.appendChild(link)
    link.click()
    link.remove()
  } catch (error) {
    console.error('Error downloading document:', error)
    alert('Erreur lors du téléchargement du document')
  }
}

const deleteDocument = async (id) => {
  if (!confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
    return
  }

  try {
    await axios.delete(`/api/documents/${id}`)
    await fetchDocuments()
    await fetchStatistics()
  } catch (error) {
    console.error('Error deleting document:', error)
    alert('Erreur lors de la suppression du document')
  }
}

const changePage = (page) => {
  currentPage.value = page
  fetchDocuments()
}

const resetUploadForm = () => {
  uploadForm.value = {
    file: null,
    title: '',
    description: '',
    file_type: '',
    document_date: new Date().toISOString().split('T')[0]
  }
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}
</script>

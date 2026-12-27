<template>
  <v-dialog
    v-model="dialog"
    max-width="520"
  >
    <v-card>
      <div class="d-flex flex-row justify-center align-center">
        <h2 class=" text-center text-accent mt-5">
          Rediģēt kolektīvu
        </h2>
        <v-btn
            v-if="isLeader"
            variant="text"
            class="mt-6 ml-2"
            color="error"
            @click="deleteGroupDialog = true"
          >
            <v-icon>mdi-trash-can-outline</v-icon>
          </v-btn>
      </div>

      <v-card-text>
        <v-form ref="editForm">
          <v-text-field
            v-model="formData.name"
            label="Nosaukums"
            required
          />

          <v-textarea
            v-model="formData.description"
            label="Apraksts"
            rows="3"
            maxlength="500"
            counter
            required
          />

          <v-text-field
            v-model="formData.city"
            label="Pilsēta"
            required
          />

          <v-text-field
            v-model="formData.address"
            label="Adrese"
            required
          />

          <div
            class="border rounded-lg pa-4 mt-4 text-center"
            @dragover.prevent
            @drop.prevent="handlePictureDrop"
          >
            <h3 class="text-subtitle-1 mb-3">
              Kolektīva attēls
            </h3>

            <!-- Bildes priekšskatījums -->
            <v-img
              v-if="picturePreview"
              :src="picturePreview"
              height="180"
              width="100%"
              cover
              class="rounded-lg mb-4"
            />

            <v-icon v-else size="50" class="mb-3">
              mdi-image-plus
            </v-icon>

            <p class="text-body-2 mb-3">
              Ievelc attēlu šeit vai izvēlies failu
            </p>

            <v-file-input
              v-model="picture"
              accept="image/*"
              label="Izvēlēties attēlu"
              variant="outlined"
              prepend-icon="mdi-camera"
              show-size
              hide-details
              clearable
            />
          </div>
        </v-form>
      </v-card-text>

      <v-card-actions>
        <v-spacer />

        <v-btn
          class="text-small letter-spacing-0"
          variant="text"
          @click="close"
        >
          Atcelt
        </v-btn>

        <v-btn
          class="text-small letter-spacing-0"
          color="accent"
          @click="save"
        >
          Saglabāt
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
  <v-dialog
    v-model="deleteGroupDialog"
    max-width="500"
  >
    <v-card class="pa-4">
      <v-card-title class="text-h6 text-center">
        {{ group.name }}
      </v-card-title>

      <v-card-text class="text-center text-wrap text-para">
        Vai vēlies dzēst šo kolektīvu?
      </v-card-text>

      <v-card-actions class="justify-center">
        <v-btn
          variant="outlined"
          @click="deleteGroup()"
        >
          Jā
        </v-btn>

        <v-btn
          class="bg-accent"
          @click="deleteGroupDialog = false"
        >
          Nē
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import axios from 'axios'
import { useAuthStore } from '@/stores/auth'

export default {
  name: 'EditDanceGroupDialog',

  props: {
    modelValue: {
      type: Boolean,
      default: false
    },

    group: {
      type: Object,
      required: true
    }
  },

  emits: [ 'update:modelValue','updated','deleted'],

  data() {
    return {
      formData: {
        name: '',
        description: '',
        city: '',
        address: ''
      },

      picture: null,
      picturePreview: null,

      authStore: useAuthStore(),
      deleteGroupDialog: false,
    }
  },

  computed: {
    dialog: {
        get() {
          return this.modelValue
        },

        set(value) {
          this.$emit('update:modelValue', value)
        }
    },
    user() {
      return this.authStore.user
    },
    isLeader() {
      if (!this.authStore.user || !this.group?.leaders) {
        return false
      }

      return this.group.leaders.some(
        leader => leader.user.id === this.authStore.user.id
      )
    },
  },
  async mounted() {
    await this.authStore.fetchProfile()
  },
  watch: {
    modelValue(value) {
      if (value) {
        this.formData = {
          name: this.group.name || '',
          description: this.group.description || '',
          city: this.group.city || '',
          address: this.group.address || ''
        }

        this.picture = null
        this.picturePreview = this.group.picture_url || null
      }
    },

    picture(file) {
      if (this.picturePreview?.startsWith('blob:')) {
        URL.revokeObjectURL(this.picturePreview)
      }

      if (file instanceof File) {
        this.picturePreview = URL.createObjectURL(file)
      } else {
        this.picturePreview = this.group.picture_url || null
      }
    }
  },
  methods: {
     async deleteGroup() {
      try {
          await axios.delete(
            `/api/danceGroups/${this.group.id}`,
            {
              withCredentials: true
            }
          )

          this.deleteGroupDialog = false
          this.dialog = false

          this.$emit('deleted')

        } catch (err) {
          console.error(
            'Kļūda dzēšot kolektīvu:',
            err.response?.data || err
          )

          alert('Neizdevās dzēst kolektīvu')
        }
    },
    handlePictureDrop(event) {
      const file = event.dataTransfer.files[0]

      if (!file) return

      if (!file.type.startsWith('image/')) {
        alert('Lūdzu, izvēlies attēla failu!')
        return
      }

      this.picture = file
    },

    close() {
      this.dialog = false
    },

    async save() {
      const { valid } = await this.$refs.editForm.validate()

      if (!valid) return

      try {
        const data = new FormData()

        data.append('name', this.formData.name)
        data.append('description', this.formData.description)
        data.append('city', this.formData.city)
        data.append('address', this.formData.address)

        if (this.picture instanceof File) {
          data.append('picture', this.picture)
        }

        // POST + method spoofing, lai Laravel korekti saņemtu failu
        data.append('_method', 'PUT')

        const res = await axios.post(
          `/api/danceGroups/${this.group.id}`,
          data,
          {
            withCredentials: true
          }
        )

        this.$emit('updated', res.data)
        this.dialog = false

      } catch (err) {
        console.error(
          'Kļūda atjauninot kolektīvu:',
          err.response?.data || err
        )

        alert('Neizdevās atjaunināt kolektīvu')
      }
    }
  }
}
</script>
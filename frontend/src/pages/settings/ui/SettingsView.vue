<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import BaseModal from './BaseModal.vue'
import ChangePasswordModal from './ChangePasswordModal.vue'
import ConfirmCodeModal from './ConfirmCodeModal.vue'
import SettingsInputModal from './SettingsInputModal.vue'
import SettingsSelect from './SettingsSelect.vue'
import ToggleSwitch from './ToggleSwitch.vue'

const router = useRouter()

const tabs = [
  { id: 'profile', label: 'Профиль' },
  { id: 'security', label: 'Безопасность' },
  { id: 'notifications', label: 'Уведомления' },
]

const privacyOptions = [
  { value: 'all', label: 'Все пользователи' },
  { value: 'contacts', label: 'Только контакты' },
  { value: 'none', label: 'Никто' },
]

const statusOptions = [
  { value: 'online', label: 'В сети' },
  { value: 'offline', label: 'Не в сети' },
  { value: 'dnd', label: 'Не беспокоить' },
]

const activeTab = ref('profile')
const modal = ref('')
const deviceName = ref('')
const pendingEmail = ref('')

const profile = ref({
  name: '',
  username: '',
  about: '',
  phone: '',
  email: '',
})

const status = ref('')
const lastSeen = ref('')
const firstMessage = ref('')

const toggles = ref({
  site: false,
  email: false,
  push: false,
  newMessages: false,
  mentions: false,
  replies: false,
  twoFactor: false,
})

const closeModal = () => {
  modal.value = ''
}

const leaveSettings = () => {
  router.push('/')
}

const openEmailModal = () => {
  modal.value = profile.value.email ? 'changeEmail' : 'linkEmail'
}

const submitEmail = (value: string) => {
  pendingEmail.value = value.trim() || 'semyon@mail.ru'
  modal.value = 'confirmCode'
}

const confirmCode = () => {
  profile.value.email = pendingEmail.value
  closeModal()
}

const confirmTwoFactor = () => {
  toggles.value.twoFactor = modal.value === 'enable2fa'
  closeModal()
}

const openEndSession = (name: string) => {
  deviceName.value = name
  modal.value = 'endSession'
}
</script>

<template>
  <div class="flex min-h-screen flex-col bg-page-bg">
    <header
      class="flex h-20 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-12"
    >
      <h1 class="text-2xl font-bold text-slate-900">Мой профиль</h1>
      <button
        type="button"
        class="cursor-pointer rounded-full p-2 transition-colors hover:bg-slate-100"
        @click="modal = 'save'"
      >
        <img src="@/shared/assets/images/icons/close.svg" alt="" class="size-6" />
      </button>
    </header>

    <div class="flex min-h-0 flex-1">
      <aside
        class="flex w-[300px] shrink-0 flex-col gap-8 border-r border-slate-200 bg-white px-6 pt-9 xl:w-[380px] xl:gap-12 xl:px-8"
      >
        <button
          v-for="tab in tabs"
          :key="tab.id"
          type="button"
          class="flex h-[72px] w-full cursor-pointer items-center rounded-full px-6 text-left text-xl font-medium text-slate-900 transition-colors xl:px-8 xl:text-2xl"
          :class="
            activeTab === tab.id
              ? 'border border-blue-200 bg-linear-to-r from-[#E6ECFA] to-[#EEF2FA]'
              : 'hover:bg-slate-50'
          "
          @click="activeTab = tab.id"
        >
          {{ tab.label }}
        </button>
      </aside>

      <main class="flex min-w-0 flex-1 flex-col items-center overflow-y-auto px-8 py-6">
        <div v-if="activeTab === 'profile'" class="w-full max-w-[820px]">
          <h2 class="text-2xl font-bold uppercase text-slate-900">Личные данные</h2>

          <div class="flex items-center gap-6 pt-9">
            <div
              class="relative size-24 shrink-0 rounded-full bg-linear-to-br from-[#3B82F6] via-[#60A5FA] to-[#22D3EE] p-[3px] shadow-[0_0_24px_rgba(59,130,246,0.45)]"
            >
              <div
                class="flex size-full items-center justify-center rounded-full bg-white text-2xl font-bold text-slate-900"
              >
                ИА
              </div>
              <button
                type="button"
                class="absolute bottom-0 right-0 flex size-8 cursor-pointer items-center justify-center rounded-full bg-linear-to-br from-[#3B82F6] to-[#22D3EE] shadow-md"
              >
                <img src="@/shared/assets/images/icons/camera.svg" alt="" class="size-4" />
              </button>
            </div>
            <div>
              <button
                type="button"
                class="cursor-pointer text-lg font-medium text-btn-from transition-opacity hover:opacity-80"
              >
                Изменить имя пользователя
              </button>
              <p class="pt-0.5 text-base text-slate-400">Семён</p>
            </div>
          </div>

          <div class="flex flex-col gap-7 pt-8">
            <div class="grid grid-cols-1 gap-7 md:grid-cols-2 md:gap-x-5">
              <div class="flex flex-col gap-3">
                <label class="pl-1 text-base font-medium text-slate-900" for="profile-name">
                  Имя
                </label>
                <input
                  id="profile-name"
                  v-model="profile.name"
                  type="text"
                  class="h-[60px] w-full rounded-[30px] border border-input-stroke bg-linear-to-b from-input-from to-input-to px-6 text-base text-slate-900 outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
                />
              </div>

              <div class="flex flex-col gap-3">
                <label class="pl-1 text-base font-medium text-slate-900" for="profile-username">
                  Username
                </label>
                <input
                  id="profile-username"
                  v-model="profile.username"
                  type="text"
                  class="h-[60px] w-full rounded-[30px] border border-input-stroke bg-linear-to-b from-input-from to-input-to px-6 text-base text-slate-900 outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
                />
              </div>
            </div>

            <div class="flex flex-col gap-3">
              <label class="pl-1 text-base font-medium text-slate-900" for="profile-about">
                О себе
              </label>
              <input
                id="profile-about"
                v-model="profile.about"
                type="text"
                class="h-[60px] w-full rounded-[30px] border border-input-stroke bg-linear-to-b from-input-from to-input-to px-6 text-base text-slate-900 outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              />
            </div>

            <div class="grid grid-cols-1 gap-7 md:grid-cols-2 md:gap-x-5">
              <div class="flex flex-col gap-3">
                <label class="pl-1 text-base font-medium text-slate-900" for="profile-phone">
                  Телефон
                </label>
                <input
                  id="profile-phone"
                  v-model="profile.phone"
                  type="tel"
                  class="h-[60px] w-full rounded-[30px] border border-input-stroke bg-linear-to-b from-input-from to-input-to px-6 text-base text-slate-900 outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
                />
              </div>

              <div class="flex flex-col gap-3">
                <label class="pl-1 text-base font-medium text-slate-900" for="profile-email">
                  Email
                </label>
                <input
                  id="profile-email"
                  v-model="profile.email"
                  type="email"
                  readonly
                  class="h-[60px] w-full cursor-pointer rounded-[30px] border border-input-stroke bg-linear-to-b from-input-from to-input-to px-6 text-base text-slate-900 outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
                  @click="openEmailModal"
                />
              </div>
            </div>

            <div class="flex flex-col gap-3">
              <p class="pl-1 text-base font-medium text-slate-900">Статус</p>
              <SettingsSelect
                v-model="status"
                :options="statusOptions"
                placeholder="В сети"
                show-dot
              />
            </div>
          </div>

          <div class="flex justify-end pt-8">
            <button
              type="button"
              class="h-14 w-full max-w-[292px] cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to text-lg font-semibold text-white shadow-lg shadow-blue-500/20 transition hover:brightness-105"
            >
              Сохранить изменения
            </button>
          </div>
        </div>

        <div v-else-if="activeTab === 'security'" class="w-full max-w-[1070px]">
          <h2 class="text-2xl font-bold uppercase text-slate-900">Безопасность аккаунта</h2>

          <div class="pt-8">
            <button
              type="button"
              class="h-[60px] w-full cursor-pointer rounded-[30px] border border-input-stroke bg-linear-to-b from-input-from to-input-to px-6 text-left text-sm text-placeholder transition-colors hover:border-btn-from"
              @click="modal = 'confirmPassword'"
            >
              Изменить пароль
            </button>
          </div>

          <div class="flex items-center justify-between gap-4 pb-6 pt-7">
            <p class="text-base text-slate-900">Двухфакторная аутентификация (2FA)</p>
            <ToggleSwitch
              :model-value="toggles.twoFactor"
              @update:model-value="modal = toggles.twoFactor ? 'disable2fa' : 'enable2fa'"
            />
          </div>

          <div class="h-px bg-slate-300/70" />

          <div class="pt-7">
            <h3 class="text-lg font-medium uppercase text-slate-900">
              Устройства, где выполнен вход
            </h3>

            <div class="flex flex-col gap-4 pb-3 pt-5">
              <div class="flex items-center gap-4">
                <div
                  class="flex size-11 shrink-0 items-center justify-center rounded-full bg-btn-from"
                >
                  <img
                    src="@/shared/assets/images/icons/device-desktop.svg"
                    alt=""
                    class="size-5"
                  />
                </div>
                <div class="min-w-0 flex-1">
                  <p class="text-base font-semibold text-slate-900">82VG</p>
                  <p class="text-base text-slate-900">
                    Мессенджер Desktop 7.4.5 x64 Microsoft Store
                  </p>
                </div>
                <button
                  type="button"
                  class="flex h-9 shrink-0 cursor-pointer items-center gap-2 rounded-full bg-red-100 px-4 text-sm font-medium text-red-500 transition-colors hover:bg-red-200/70"
                  @click="openEndSession('Chrome - Windows')"
                >
                  <img src="@/shared/assets/images/icons/forbidden.svg" alt="" class="size-4" />
                  Завершить
                </button>
              </div>

              <div class="flex items-center gap-4">
                <div
                  class="flex size-11 shrink-0 items-center justify-center rounded-full bg-btn-from"
                >
                  <img src="@/shared/assets/images/icons/device-mobile.svg" alt="" class="size-5" />
                </div>
                <div class="min-w-0 flex-1">
                  <p class="text-base font-semibold text-slate-900">Honor 90X</p>
                  <p class="text-base text-slate-900">Telegram Android 7.4.5 x64 Microsoft Store</p>
                </div>
                <button
                  type="button"
                  class="flex h-9 shrink-0 cursor-pointer items-center gap-2 rounded-full bg-red-100 px-4 text-sm font-medium text-red-500 transition-colors hover:bg-red-200/70"
                  @click="openEndSession('Honor 90X')"
                >
                  <img src="@/shared/assets/images/icons/forbidden.svg" alt="" class="size-4" />
                  Завершить
                </button>
              </div>
            </div>

            <button
              type="button"
              class="flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-red-100 text-sm font-medium text-red-500 transition-colors hover:bg-red-200/70"
              @click="modal = 'logoutAll'"
            >
              <img src="@/shared/assets/images/icons/forbidden.svg" alt="" class="size-4" />
              Выйти на всех устройствах
            </button>
          </div>

          <div class="py-7">
            <div class="h-px bg-slate-300/70" />
          </div>

          <div>
            <h3 class="text-lg font-medium uppercase text-slate-900">Кто видит мои данные</h3>

            <div class="grid grid-cols-1 gap-6 pt-5 md:grid-cols-2">
              <SettingsSelect
                v-model="lastSeen"
                :options="privacyOptions"
                placeholder="Кто видит время моего последнего визита?"
              />
              <SettingsSelect
                v-model="firstMessage"
                :options="privacyOptions"
                placeholder="Кто может писать мне первым?"
              />
            </div>
          </div>

          <div class="flex justify-end pt-12">
            <button
              type="button"
              class="h-14 w-full max-w-[292px] cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to text-lg font-semibold text-white shadow-lg shadow-blue-500/20 transition hover:brightness-105"
            >
              Сохранить изменения
            </button>
          </div>
        </div>

        <div v-else class="w-full max-w-[904px]">
          <h2 class="pb-8 text-2xl font-bold uppercase text-slate-900">Уведомления</h2>

          <div class="rounded-[30px] bg-linear-to-r from-input-from/80 to-input-to/90 px-7 py-6">
            <h3 class="text-xl font-bold text-slate-900">Способы получения уведомлений</h3>

            <div class="flex flex-col gap-6 pt-6">
              <div class="flex items-center justify-between gap-4">
                <p class="text-base text-slate-900">Уведомления на сайте</p>
                <ToggleSwitch v-model="toggles.site" />
              </div>
              <div class="flex items-center justify-between gap-4">
                <p class="text-base text-slate-900">Email - уведомления</p>
                <ToggleSwitch v-model="toggles.email" />
              </div>
              <div class="flex items-center justify-between gap-4">
                <p class="text-base text-slate-900">Push-уведомления</p>
                <ToggleSwitch v-model="toggles.push" />
              </div>
            </div>
          </div>

          <div class="flex w-full justify-center py-8">
            <div class="h-px w-[88%] bg-btn-from/80" />
          </div>

          <div class="rounded-[30px] bg-linear-to-r from-input-from/80 to-input-to/90 px-7 py-6">
            <h3 class="text-xl font-bold text-slate-900">О событиях</h3>

            <div class="flex flex-col gap-6 pt-6">
              <div class="flex items-center justify-between gap-4">
                <p class="text-base text-slate-900">Новые сообщения</p>
                <ToggleSwitch v-model="toggles.newMessages" />
              </div>
              <div class="flex items-center justify-between gap-4">
                <p class="text-base text-slate-900">Упоминания в чатах</p>
                <ToggleSwitch v-model="toggles.mentions" />
              </div>
              <div class="flex items-center justify-between gap-4">
                <p class="text-base text-slate-900">Ответы на ваши сообщения</p>
                <ToggleSwitch v-model="toggles.replies" />
              </div>
            </div>
          </div>

          <div class="flex justify-end pt-8">
            <button
              type="button"
              class="h-14 w-full max-w-[292px] cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to text-lg font-semibold text-white shadow-lg shadow-blue-500/20 transition hover:brightness-105"
            >
              Сохранить изменения
            </button>
          </div>
        </div>
      </main>
    </div>

    <BaseModal
      v-if="modal === 'save'"
      title="Сохранить изменения?"
      description="Если продолжить без сохранения, изменения на этой вкладке будут потеряны."
      confirm-label="Не сохранять"
      danger
      @cancel="closeModal"
      @confirm="leaveSettings"
    />

    <BaseModal
      v-if="modal === 'logoutAll'"
      title="Выйти на всех устройствах?"
      description="Все сеансы завершатся, включая текущий. Для продолжения потребуется снова войти."
      confirm-label="Завершить"
      danger
      @cancel="closeModal"
      @confirm="closeModal"
    />

    <BaseModal
      v-if="modal === 'endSession'"
      title="Завершить сеанс?"
      :description="`На устройстве ${deviceName} потребуется снова войти в аккаунт.`"
      confirm-label="Завершить"
      danger
      @cancel="closeModal"
      @confirm="closeModal"
    />

    <SettingsInputModal
      v-if="modal === 'changeEmail'"
      title="Изменить email"
      description="Отправим письмо с кодом подтверждения на новый адрес."
      placeholder="Новый email"
      input-type="email"
      confirm-label="Получить код"
      @cancel="closeModal"
      @confirm="submitEmail"
    />

    <SettingsInputModal
      v-if="modal === 'linkEmail'"
      title="Привязать email"
      description="Отправим письмо с кодом подтверждения на указанный адрес."
      placeholder="Email"
      input-type="email"
      confirm-label="Получить код"
      @cancel="closeModal"
      @confirm="submitEmail"
    />

    <BaseModal
      v-if="modal === 'disable2fa'"
      title="Отключить 2FA?"
      description="После отключения для входа будет достаточно пароля."
      confirm-label="Продолжить"
      @cancel="closeModal"
      @confirm="confirmTwoFactor"
    />

    <BaseModal
      v-if="modal === 'enable2fa'"
      title="Включить 2FA?"
      description="При входе после ввода пароля нужно будет ввести код из письма."
      confirm-label="Продолжить"
      @cancel="closeModal"
      @confirm="confirmTwoFactor"
    />

    <ConfirmCodeModal
      v-if="modal === 'confirmCode'"
      :email="pendingEmail"
      @cancel="closeModal"
      @confirm="confirmCode"
    />

    <ChangePasswordModal
      v-if="modal === 'changePassword'"
      @cancel="closeModal"
      @confirm="closeModal"
    />

    <SettingsInputModal
      v-if="modal === 'confirmPassword'"
      title="Подтвердите пароль"
      description="Введите текущий пароль, чтобы продолжить."
      placeholder="Текущий пароль"
      input-type="password"
      confirm-label="Продолжить"
      @cancel="closeModal"
      @confirm="modal = 'changePassword'"
    />
  </div>
</template>

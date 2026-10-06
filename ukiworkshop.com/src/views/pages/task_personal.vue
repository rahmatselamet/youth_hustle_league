<template>
  <div class="signature p-3 dashboard-task-personal-outer">
    <div class="dashboard-task-personal-header">
      <div class="d-flex align-items-center mb-2 justify-content-between">
        <div class="flex-grow-1 text-left">
          <h5 style="font-size: 20px; margin:0;"><strong>Personal Tasks</strong></h5>
          <small class="text-muted" style="font-size: 11px; margin-top:0">14 days after the deadline, tasks will be automatically deleted.</small>
        </div>
        <b-button variant="success" size="sm" class="p-1 px-2" @click="showModal = true">
          <i class="fa fa-plus"></i>
        </b-button>
      </div>
    </div>
    <div class="dashboard-task-personal-list flex-grow-1">
      <ul class="list-group sticky-group-scrollable">
      <li v-for="(task, idx) in tasks" :key="task.id" class="list-group-item-personal p-0">
        <div class="w-100 p-3 position-relative">
          <div :class="['priority-border', priorityClass(task.priority)]"></div>
          <div>
            <div v-if="showOwnerName(task)">
              <span class="size13 font-weight-bold" style="color:#f86c6b;">
                {{ task.user && task.user.name ? task.user.name : 'User #' + task.user_id }}
              </span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="size12 text-muted">{{ formatDate(task.created_at) }}</span>
              <div>
                <!-- Tombol edit & hapus hanya aktif jika user login adalah pemilik task -->
                <a
                  href="javascript:void(0);"
                  @click="editTask(task)"
                  class="text-brown mr-2"
                  :style="{ pointerEvents: canEdit(task) ? 'auto' : 'none', opacity: canEdit(task) ? 1 : 0.4 }"
                >
                  <i class="fa fa-pencil"></i>
                </a>
                <a
                  href="javascript:void(0);"
                  @click="deleteTask(task.id)"
                  class="text-danger"
                  :style="{ pointerEvents: canEdit(task) ? 'auto' : 'none', opacity: canEdit(task) ? 1 : 0.4 }"
                >
                  <i class="fa fa-trash"></i>
                </a>
              </div>
            </div>
            <div class="d-flex align-items-center mb-1" style="min-height:32px;">
              <strong style="font-size: 14px;">{{ task.title }}</strong>
              <div class="ml-auto d-flex align-items-center" style="height:100%;">
                <input
                  type="checkbox"
                  :checked="!!task.completed"
                  :disabled="!canEdit(task)"
                  @change="toggleCompleted(task)"
                  style="width:18px;height:18px;cursor:pointer;vertical-align:middle;"
                  title="Mark as completed"
                />
              </div>
            </div>
            <div class="mb-1 size13" style="color:#848484;" v-html="formatNote(task.note)"></div>
            <div class="d-flex justify-content-end align-items-center">
              <div class="size12 text mr-auto" v-if="task.deadline">
                <span v-if="daysLeft(task.created_at, task.deadline) !== null">
                  {{ daysLeft(task.created_at, task.deadline) }} days left
                </span>
              </div>
              <div class="size12 text" v-if="task.deadline">
                Deadline: {{ formatDate(task.deadline) }}
              </div>
            </div>
            <div class="size12 text mt-1" v-if="task.creator && task.creator.name && task.creator.id !== task.user_id">
              From: <span style="color:#848484;">{{ task.creator.name }}</span>
            </div>
          </div>
        </div>
      </li>
      <li v-if="tasks.length === 0" class="text-center p-1">
        <i>No Personal Task Available</i>
      </li>
    </ul>
    </div>
    <b-modal v-model="showModal" hide-footer hide-header>
      <div class="position-relative">
        <i class="fa fa-close btn-close-modal" @click="showModal = false"></i>
        <h5 class="mb-3">{{ editMode ? 'Edit Task' : 'Add Task' }}</h5>
        <form @submit.prevent="saveTask">
          <b-form-group label="Assign Task">
            <label class="radio-inline no-padding mr-3">
              <input type="radio" value="me" v-model="assignType" />
              <span>For Me</span>
            </label>
            <label class="radio-inline no-padding mr-1">
              <input type="radio" value="other" v-model="assignType" />
              <span>For Other</span>
            </label>
          </b-form-group>
          <b-form-group label="Title">
            <b-form-input v-model="form.title" required></b-form-input>
          </b-form-group>
          <b-form-group label="Priority">
            <div class="d-flex">
              <label class="priority-radio mr-3">
                <input type="radio" value="very" v-model="form.priority" />
                <span class="priority-dot priority-very"></span>
                <span class="ml-1">Very Important</span>
              </label>
              <label class="priority-radio mr-3">
                <input type="radio" value="important" v-model="form.priority" />
                <span class="priority-dot priority-important"></span>
                <span class="ml-1">Important</span>
              </label>
              <label class="priority-radio">
                <input type="radio" value="lite" v-model="form.priority" />
                <span class="priority-dot priority-lite"></span>
                <span class="ml-1">Lite</span>
              </label>
            </div>
          </b-form-group>
          <b-form-group label="Deadline">
            <b-form-input type="date" v-model="form.deadline"></b-form-input>
          </b-form-group>
          <b-form-group label="Note">
            <b-form-textarea v-model="form.note" rows="10" placeholder="Detail task..."></b-form-textarea>
          </b-form-group>
          <b-form-group v-if="assignType === 'other'" label="Select User">
            <b-form-select v-model="form.user_id" :options="userOptions.map(u => ({ value: u.id, text: u.name }))" required />
          </b-form-group>
          <b-button type="submit" variant="primary" class="btn-min-width float-right">
            <i class="fa fa-save mr-"></i>
            Save
          </b-button>
        </form>
      </div>
    </b-modal>
  </div>
</template>
<style>
  /* .sticky-group-scrollable {
    max-height: calc(12 * 57px);
    min-height: calc(12 * 57px);
    overflow-y: auto;
    overflow-x: hidden;
    background: transparent;
    border: none;
    box-shadow: none;
  } */
  .dashboard-task-personal-outer {
  height: 100%;
  display: flex;
  flex-direction: column;
  padding-bottom: 0 !important;
  box-sizing: border-box;
}
.dashboard-task-personal-header {
  flex-shrink: 0;
}
.dashboard-task-personal-list {
  flex: 1 1 auto;
  min-height: 0;
  display: flex;
  flex-direction: column;
}
.sticky-group-scrollable {
  flex: 1 1 auto;
  min-height: 0;
  max-height: 100%;
  overflow-y: auto;
  overflow-x: hidden;
  background: transparent;
  border: none;
  box-shadow: none;
}
  .list-group-item-personal {
    background: none !important;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 8px 32px 0 rgba(31,38,135,0.10);
    border-radius: 16px 8px 8px 16px;
    color: var(--uki-text-body, rgb(185, 77, 31)) !important;
    margin-bottom: 8px;
  }
  /* .b-form-textarea, textarea.form-control {
    min-height: 240px !important;
    resize: vertical;
  } */
  .priority-dot {
    display: inline-block;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    vertical-align: middle;
    margin-bottom: 2px;
    border: 2px solid #fff;
  }
  .priority-very {
    background: #e53935; /* merah */
  }
  .priority-important {
    background: #fbc02d; /* kuning */
  }
  .priority-lite {
    background: #43a047; /* hijau */
  }
  .priority-radio input[type="radio"] {
    display: none;
  }
  .priority-radio .priority-dot {
    border: 2px solid #bbb;
    margin-right: 2px;
    cursor: pointer;
  }
  .priority-radio input[type="radio"]:checked + .priority-dot {
    border: 2px solid #222;
    box-shadow: 0 0 4px #222;
  }
  .priority-border {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 8px;
    border-radius: 8px 0 0 8px;
    min-height: 56px;
    height: 100%;
    margin-right: 0;
    flex-shrink: 0;
    align-self: stretch;
    z-index: 1;
  }
  .task-personal-content {
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,0.18);
    border-radius: 12px;
  }
  .w-100.p-3 {
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,0.8); /* atau warna lain sesuai tema */
    border-radius: 12px;
  }
</style>
<script>
import axios from 'axios';

export default {
  name: 'TaskPersonal',
  data() {
    return {
      tasks: [],
      showModal: false,
      editMode: false,
      form: {
        id: null,
        title: '',
        note: '',
        deadline: '',
        completed: false,
        created_at: '',
        priority: 'important', // default
        user_id: null,
      },
      assignType: 'me', // 'me' atau 'other'
      userOptions: [], // daftar user aktif cabang sama
    };
  },
  created() {
    this.fetchTasks();
    this.fetchUserOptions();
  },
  methods: {
    async fetchTasks() {
      try {
        const res = await this.$axios.get('personal-task');
        this.tasks = res.data.data;
      } catch (e) {
        this.tasks = [];
      }
    },
    async fetchUserOptions() {
      const user = this.$store.getters.user;
      try {
        const res = await this.$axios.get('user', {
          params: {
            branch_id: user.branch_id,
            status: 'active',
            per_page: 'All'
          }
        });
        // Ambil hanya id dan name
        this.userOptions = res.data.data.map(u => ({
          id: u.id,
          name: u.name
        }));
      } catch (e) {
        this.userOptions = [];
      }
    },
    showOwnerName(task) {
      const user = this.$store.getters.user;
      return user && (user.role_id === 1 || user.role_id === 6);
    },
    async saveTask() {
      try {
        const user = this.$store.getters.user;
        if (this.editMode) {
          await this.$axios.post(`personal-task/${this.form.id}`, this.form);
        } else {
          // Jika assignType 'me', user_id = user login
          this.form.user_id = this.assignType === 'me' ? user.id : this.form.user_id;
          this.form.branch_id = user.branch_id;
          await this.$axios.post('personal-task', this.form);
        }
        this.fetchTasks();
      } catch (e) {}
      this.resetForm();
      this.showModal = false;
    },
    editTask(task) {
      this.form = { ...task };
      this.editMode = true;
      this.showModal = true;
    },
    async deleteTask(id) {
      try {
        await this.$axios.delete(`personal-task/${id}`);
        this.fetchTasks();
      } catch (e) {}
    },
    canEdit(task) {
      const user = this.$store.getters.user;
      return user && user.id === task.user_id;
    },
    canCheck(task) {
      const user = this.$store.getters.user;
      return user && user.id === task.user_id;
    },
    async toggleCompleted(task) {
      // Toggle completed status
      const newStatus = !task.completed;
      try {
        await this.$axios.post(`personal-task/${task.id}`, {
          ...task,
          completed: newStatus,
          // Kirim field lain yang wajib (title, note, deadline, priority)
          title: task.title,
          note: task.note,
          deadline: task.deadline,
          priority: task.priority,
        });
        task.completed = newStatus; // update lokal
      } catch (e) {
        // Optional: tampilkan error jika gagal
      }
    },
    resetForm() {
      this.form = { id: null, title: '', note: '', deadline: '', completed: false, created_at: '', priority: 'important', user_id: null };
      this.assignType = 'me';
      this.editMode = false;
    },
    formatDate(date) {
      if (!date) return '';
      const d = new Date(date);
      return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    },
    formatNote(note) {
      if (!note) return '';
      return note.replace(/\n/g, '<br>');
    },
    priorityClass(priority) {
      if (priority === 'very') return 'priority-very';
      if (priority === 'important') return 'priority-important';
      return 'priority-lite';
    },
    priorityLabel(priority) {
      if (priority === 'very') return 'Very Important';
      if (priority === 'important') return 'Important';
      return 'Lite';
    },
    daysLeft(created, deadline) {
      if (!deadline) return null;
      const today = new Date();
      const deadlineDate = new Date(deadline);
      const diffTime = deadlineDate.setHours(0,0,0,0) - today.setHours(0,0,0,0);
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
      return diffDays > 0 ? diffDays : 0;
    },
  },
};
</script>
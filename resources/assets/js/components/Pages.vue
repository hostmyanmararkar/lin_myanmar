<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">All Pages</h3>

            <div class="card-tools">
              <a class="btn btn-primary" @click.prevent="openModal" href="#">
                <i class="fas fa-plus-circle"></i> Add New
              </a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body table-responsive p-0">
            <table class="table table-hover">
              <tbody>
                <tr>
                  <th>Title</th>
                  <th>Content</th>
                  <th>Modify</th>
                </tr>
                <tr v-for="page in pages" v-bind:key="page.id">
                  <td>{{page.title}}</td>
                  <td v-html="truncate(page.body, 100, ' ...')"></td>
                  <td>
                    <a
                      @click.prevent="editPage(page)"
                      class="btn btn-primary btn-sm text-white mr-2"
                      data-toggle="modal"
                      data-target=".page-modal-xl"
                      href="#"
                    >
                      <i class="fas fa-edit"></i>
                    </a>
                    <a @click.prevent="deletePage(page.id)" href="#" class="btn btn-danger btn-sm">
                      <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
    </div>

    <!-- Modal -->
    <div
      class="modal fade page-modal-xl"
      id="editPage"
      tabindex="-1"
      role="dialog"
      aria-labelledby="editPageLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <form @submit.prevent="pageCreateEdit" @keydown="form.onKeydown($event)">
            <div class="modal-header">
              <h5
                class="modal-title"
                id="editPageLabel"
                v-html="this.editMode ? 'Edit Page' : 'Add Page'"
              ></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="title">Page Title</label>
                <input
                  required
                  v-model="form.title"
                  type="text"
                  name="title"
                  id="title"
                  class="form-control"
                  placeholder="Enter page title"
                  :class="{ 'is-invalid': form.errors.has('title') }"
                >
                <has-error :form="form" field="title"></has-error>
              </div>

              <div class="form-group">
                <label>Page body</label>
                <ckeditor
                  required
                  v-model="form.body"
                  name="body"
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.has('body') }"
                  :editor="editor"
                  :config="editorConfig"
                ></ckeditor>
                <has-error :form="form" field="body"></has-error>
              </div>
            </div>
            <div class="modal-footer">
              <button
                :disabled="form.busy"
                type="submit"
                class="btn btn-primary float-right"
                v-html="this.editMode ? 'Update' : 'Add Page'"
              ></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

export default {
  data() {
    return {
      editMode: false,
      editPageId: "",
      pages: {},
      form: new Form({
        title: "",
        body: ""
      }),

      editor: ClassicEditor,
      editorData: "<p></p>",
      editorConfig: {
        toolbar: [
          "heading",
          "|",
          "bold",
          "italic",
          "link",
          "bulletedList",
          "numberedList",
          "blockQuote",
          "insertTable",
          "undo",
          "redo"
        ]
      }
    };
  },
  methods: {
    openModal() {
      this.form.reset();
      this.editMode = false;
      $(".page-modal-xl").modal("show");
    },
    truncate(text, stop, clamp) {
      return text.slice(0, stop) + (stop < text.length ? clamp || "..." : "");
    },

    getPages() {
      axios.get("/api/pages").then(({ data }) => (this.pages = data));
    },

    pageCreateEdit() {
      if (this.editMode === false) {
        // Adding new page
        this.form.post("/api/pages").then(() => {
          $(".page-modal-xl").modal("hide");
          Swal.fire({
            type: "success",
            title: "Page created!",
            text: "Your page has been created",
            showConfirmButton: false,
            timer: 1500
          });
          this.getPages();
          this.form.reset();
        });
      } else {
        // Editing the existing page
        this.form.put("/api/pages/" + this.editPageId).then(() => {
          $(".page-modal-xl").modal("hide");
          Swal.fire({
            type: "success",
            title: "Page updated!",
            text: "Your page has been updated!",
            showConfirmButton: false,
            timer: 1500
          });
          this.getPages();
          this.form.reset();
        });
      }
    },

    editPage(page) {
      this.editMode = true;
      this.form.fill(page);
      this.editPageId = page.id;
    },

    deletePage(id) {
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        type: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
      })
        .then(result => {
          if (result.value) {
            axios.delete("/api/pages/" + id).then(() => {
              Swal.fire({
                type: "success",
                title: "Page deleted!",
                text: "This page has been deleted!",
                showConfirmButton: false,
                timer: 1500
              });
              this.getPages();
            });
          }
        })
        .catch(err => console.log(err));
    }
  },

  mounted() {
    this.getPages();
  }
};
</script>
<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">All News</h3>

            <div class="card-tools">
              <a class="btn btn-primary" @click.prevent="openModal" href="#">
                <i class="fas fa-plus-circle"></i> Add News
              </a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body table-responsive p-0">
            <table class="table table-hover">
              <tbody>
                <tr>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Content</th>
                  <th>Modify</th>
                </tr>
                <tr v-for="news in allNews" v-bind:key="news.id">
                  <td>{{news.title}}</td>
                  <td>
                    <span v-for="category in categories" :key="category.id">
                      <span v-if="category.id == news.category">{{category.category_name}}</span>
                    </span>
                  </td>
                  <td v-html="truncate(news.body, 250, ' ...')"></td>
                  <td>
                    <a
                      @click.prevent="editNews(news)"
                      class="btn btn-primary btn-sm text-white mr-2"
                      data-toggle="modal"
                      data-target=".page-modal-xl"
                      href="#"
                    >
                      <i class="fas fa-edit"></i>
                    </a>
                    <a @click.prevent="deleteNews(news.id)" href="#" class="btn btn-danger btn-sm">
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
      id="editNews"
      tabindex="-1"
      role="dialog"
      aria-labelledby="editNewsLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <form @submit.prevent="newsCreateEdit" @keydown="form.onKeydown($event)">
            <div class="modal-header">
              <h5
                class="modal-title"
                id="editNewsLabel"
                v-html="this.editMode ? 'Edit News' : 'Add News'"
              ></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="title">Title</label>
                <input
                  required
                  v-model="form.title"
                  type="text"
                  name="title"
                  id="title"
                  class="form-control"
                  placeholder="Enter title"
                  :class="{ 'is-invalid': form.errors.has('title') }"
                />
                <has-error :form="form" field="title"></has-error>
              </div>

              <div class="row">
                <div class="col-md">
                  <div class="form-group">
                    <label for="category">Category</label>
                    <select
                      v-model="form.category"
                      name="category"
                      id="category"
                      class="form-control"
                      :class="{ 'is-invalid': form.errors.has('title') }"
                      placeholder="Choose or type new"
                    >
                      <option
                        v-for="(category, index) in categories"
                        :key="index"
                        :value="category.id"
                      >{{category.category_name}}</option>
                    </select>
                    <has-error :form="form" field="category"></has-error>
                  </div>
                </div>
                <div class="col-md">
                  <div class="form-group">
                    <label for="image">Image</label>
                    <input
                      class="form-control"
                      :class="{ 'is-invalid': form.errors.has('title') }"
                      type="file"
                      name="image"
                      id="image"
                      @change="imageChanged"
                    />
                    <!-- <img v-if="this.editMode":src="'/storage/'+form.image" style="width: 150px; margin: 15px 0 0 10px;"> -->
                    <has-error :form="form" field="category"></has-error>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Body</label>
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
                v-html="this.editMode ? 'Update' : 'Add News'"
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
      editNewsId: "",
      allNews: {},
      categories: {},
      form: new Form({
        title: "",
        category: "",
        image: "",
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

    getNews() {
      axios.get("/api/news").then(({ data }) => (this.allNews = data));
    },
    getCategories() {
      axios.get("/api/categories").then(({ data }) => (this.categories = data));
    },

    newsCreateEdit() {
      if (this.editMode === false) {
        // Adding new news
        this.form
          .submit("post", "/api/news", {
            // Transform form data to FormData
            transformRequest: [
              function(data, headers) {
                return objectToFormData(data);
              }
            ]
          })
          .then(() => {
            $(".page-modal-xl").modal("hide");
            Swal.fire({
              type: "success",
              title: "News created!",
              text: "Your news has been created",
              showConfirmButton: false,
              timer: 1500
            });
            this.getNews();
            this.form.reset();
          });
      } else {
        // Editing the existing news
        this.form
          .submit("post", "/api/news/" + this.editNewsId, {
            // Transform form data to FormData
            transformRequest: [
              function(data, headers) {
                return objectToFormData(data);
              }
            ]
          })
          .then(() => {
            $(".page-modal-xl").modal("hide");
            Swal.fire({
              type: "success",
              title: "News updated!",
              text: "Your news has been updated!",
              showConfirmButton: false,
              timer: 1500
            });
            this.getNews();
            this.form.reset();
          });
      }
    },

    editNews(news) {
      this.editMode = true;
      this.form.fill(news);
      this.editNewsId = news.id;
    },

    imageChanged(e) {
      const file = e.target.files[0];
      this.form.image = file;
    },

    deleteNews(id) {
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
            axios.delete("/api/news/" + id).then(() => {
              Swal.fire({
                type: "success",
                title: "News deleted!",
                text: "This news has been deleted!",
                showConfirmButton: false,
                timer: 1500
              });
              this.getNews();
            });
          }
        })
        .catch(err => console.log(err));
    }
  },

  mounted() {
    this.getNews();
    this.getCategories();
  }
};
</script>
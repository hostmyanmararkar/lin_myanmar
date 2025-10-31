<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <form @submit.prevent="createPage" @keydown="form.onKeydown($event)">
          <div class="card">
            <!-- <div class="card-header">Add New Page</div> -->
            <div class="card-body">
              <div class="form-group">
                <label for="title">Page Title</label>
                <input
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
            <!-- <div class="card-footer">
              <button
                :disabled="form.busy"
                type="submit"
                class="btn btn-primary float-right"
              >Add Page</button>
            </div>-->
          </div>
          <!-- end of card -->
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

export default {
  name: "app",
  data() {
    return {
      form: new Form({
        title: "",
        body: ""
      }),

      editor: ClassicEditor,
      editorData: "<p></p>",
      editorConfig: {
        // config goes here
      }
    };
  },

  mounted() {
    // console.log("Component mounted.");
  },

  methods: {
    createPage() {
      // Submit the form via a POST request
      this.form.post("/api/pages").then(({ data }) => {
        console.log(data);
      });
    }
  }
};
</script>
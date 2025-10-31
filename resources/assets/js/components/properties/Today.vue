<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">All Today Properties</h3>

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
                  <th>Type</th>
                  <th>Image</th>
                  <th>Description</th>
                  <th>Modify</th>
                </tr>
                <tr v-for="property in properties" v-bind:key="property.id">
                  <td>{{property.type}}</td>
                  <td>
                    <img :src="'/storage/'+property.image" />
                  </td>
                  <td v-html="truncate(property.description, 300, ' ...')"></td>
                  <td>
                    <a
                      @click.prevent="editProperty(property)"
                      class="btn btn-primary btn-sm text-white mr-2 mb-2"
                      data-toggle="modal"
                      data-target=".page-modal-xl"
                      href="#"
                    >
                      <i class="fas fa-edit"></i>
                    </a>
                    <a
                      @click.prevent="deleteProperty(property.id)"
                      href="#"
                      class="btn btn-danger btn-sm"
                    >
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
    <div class="modal fade page-modal-xl" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <form
            @submit.prevent="propertyCreateEdit"
            enctype="multipart/form-data"
            @keydown="form.onKeydown($event)"
          >
            <div class="modal-header">
              <h5 class="modal-title" v-html="this.editMode ? 'Edit Property' : 'Add Property'"></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-row">
                <div class="col">
                  <div class="form-group">
                    <label for="type">Property Type</label>
                    <select
                      required
                      v-model="form.type"
                      name="type"
                      id="type"
                      class="form-control"
                      :class="{ 'is-invalid': form.errors.has('type') }"
                    >
                      <option value="To Buy" selected>To Buy</option>
                      <option value="To Rent">To Rent</option>
                    </select>
                    <has-error :form="form" field="type"></has-error>
                  </div>
                </div>
                <div class="col">
                  <div class="form-group">
                    <label for="image">Property Image</label>
                    <small class="badge badge-danger">Recommended: 500 x 300</small>
                    <input
                      type="file"
                      name="image"
                      id="image"
                      class="form-control"
                      :class="{ 'is-invalid': form.errors.has('image') }"
                      @change="imageChanged"
                    />
                    <has-error :form="form" field="image"></has-error>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Property Description</label>
                <ckeditor
                  required
                  v-model="form.description"
                  name="description"
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.has('description') }"
                  :editor="editor"
                  :config="editorConfig"
                ></ckeditor>
                <has-error :form="form" field="description"></has-error>
              </div>
            </div>
            <div class="modal-footer">
              <button
                :disabled="form.busy"
                type="submit"
                class="btn btn-primary float-right"
                v-html="this.editMode ? 'Update' : 'Add Property'"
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
      editPropertyId: "",
      properties: {},
      form: new Form({
        type: "",
        image: "",
        description: ""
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

    getProperties() {
      axios.get("/api/properties").then(({ data }) => (this.properties = data));
    },

    imageChanged(e) {
      const file = e.target.files[0];
      this.form.image = file;
    },

    propertyCreateEdit() {
      if (this.editMode === false) {
        // Adding new page
        this.form
          .submit("post", "/api/properties", {
            // Transform form data to FormData
            transformRequest: [
              function(data, headers) {
                return objectToFormData(data);
              }
            ]
          })
          .then(({ data }) => {
            $(".page-modal-xl").modal("hide");
            this.getProperties();
            this.form.reset();
            Swal.fire({
              type: "success",
              title: "Property created!",
              text: "Your page has been created",
              showConfirmButton: false,
              timer: 1500
            });
          })
          .catch(err => console.log(err));
      } else {
        // Editing the existing page
        this.form
          .submit("post", "/api/properties/" + this.editPropertyId, {
            // Transform form data to FormData
            transformRequest: [
              function(data, headers) {
                return objectToFormData(data);
              }
            ]
          })
          .then(({ data }) => {
            $(".page-modal-xl").modal("hide");
            this.getProperties();
            this.form.reset();

            Swal.fire({
              type: "success",
              title: "Property updated!",
              text: "Your page has been updated!",
              showConfirmButton: false,
              timer: 1500
            });
          })
          .catch(err => console.log(err));
      }
    },

    editProperty(property) {
      this.editMode = true;
      this.form.fill(property);
      this.editPropertyId = property.id;
    },

    deleteProperty(id) {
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
            axios.delete("/api/properties/" + id).then(() => {
              Swal.fire({
                type: "success",
                title: "Property deleted!",
                text: "This page has been deleted!",
                showConfirmButton: false,
                timer: 1500
              });
              this.getProperties();
            });
          }
        })
        .catch(err => console.log(err));
    }
  },

  mounted() {
    this.getProperties();
  }
};
</script>
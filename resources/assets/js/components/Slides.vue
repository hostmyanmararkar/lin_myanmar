<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">All Slides</h3>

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
                  <th>Image / Video URL</th>
                  <th>Modify</th>
                </tr>
                <tr v-for="slide in slides" v-bind:key="slide.id">
                  <td>{{slide.type}}</td>
                  <td>
                    <span v-if="slide.image">
                      <img class="img_max_width" :src="'/storage/'+slide.image" />
                    </span>
                    <a :href="slide.video" target="_blank" v-if="slide.video">{{slide.video}}</a>
                  </td>
                  <td>
                    <a
                      @click.prevent="editSlide(slide)"
                      class="btn btn-primary btn-sm text-white mr-2 mb-2"
                      data-toggle="modal"
                      data-target=".page-modal"
                      href="#"
                    >
                      <i class="fas fa-edit"></i>
                    </a>
                    <a
                      @click.prevent="deleteSlide(slide.id)"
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
    <div class="modal fade page-modal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form
            @submit.prevent="slideCreateEdit"
            enctype="multipart/form-data"
            @keydown="form.onKeydown($event)"
          >
            <div class="modal-header">
              <h5 class="modal-title" v-html="editMode ? 'Edit Slide' : 'Add Slide'"></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="type">Slide Type</label>
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="radio"
                    name="type"
                    id="type1"
                    v-model="form.type"
                    :class="{ 'is-invalid': form.errors.has('type') }"
                    value="Image Slide"
                    checked
                  />
                  <label class="form-check-label" for="type1">Image Slide</label>
                </div>
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="radio"
                    name="type"
                    id="type2"
                    v-model="form.type"
                    :class="{ 'is-invalid': form.errors.has('type') }"
                    value="Video Slide"
                  />
                  <label class="form-check-label" for="type2">Video Slide</label>
                </div>
                <has-error :form="form" field="type"></has-error>
              </div>

              <div v-if="form.type == 'Image Slide'" class="form-group">
                <label for="image">Slide Image</label>
                <input
                  type="file"
                  name="image"
                  id="image"
                  required
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.has('image') }"
                  @change="imageChanged"
                />
                <has-error :form="form" field="image"></has-error>
              </div>
              <div v-if="form.type == 'Video Slide'" class="form-group">
                <label for="image">YouTube Video URL</label>
                <input
                  type="text"
                  name="video"
                  id="video"
                  v-model="form.video"
                  required
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.has('video') }"
                />
                <has-error :form="form" field="video"></has-error>
              </div>
            </div>
            <div class="modal-footer">
              <button
                :disabled="form.busy"
                type="submit"
                class="btn btn-primary float-right"
                v-html="editMode ? 'Update' : 'Add Slide'"
              ></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      editMode: false,
      editSlideId: "",
      slides: {},
      form: new Form({
        type: "",
        image: "",
        video: ""
      })
    };
  },
  methods: {
    openModal() {
      this.form.reset();
      this.editMode = false;
      $(".page-modal").modal("show");
    },

    getSlides() {
      axios.get("/api/slides").then(({ data }) => (this.slides = data));
    },

    imageChanged(e) {
      const file = e.target.files[0];
      this.form.image = file;
    },

    slideCreateEdit() {
      if (this.editMode === false) {
        // Adding new page
        this.form
          .submit("post", "/api/slides", {
            // Transform form data to FormData
            transformRequest: [
              function(data, headers) {
                console.log(data);
                console.log(objectToFormData(data));
                return objectToFormData(data);
              }
            ]
          })
          .then(({ data }) => {
            $(".page-modal").modal("hide");
            this.getSlides();
            this.form.reset();
            Swal.fire({
              type: "success",
              title: "Slide created!",
              text: "Your page has been created",
              showConfirmButton: false,
              timer: 1500
            });
          })
          .catch(err => console.log(err));
      } else {
        // Editing the existing page
        this.form
          .submit("post", "/api/slides/" + this.editSlideId, {
            // Transform form data to FormData
            transformRequest: [
              function(data, headers) {
                return objectToFormData(data);
              }
            ]
          })
          .then(({ data }) => {
            $(".page-modal").modal("hide");
            this.getSlides();
            this.form.reset();

            Swal.fire({
              type: "success",
              title: "Slide updated!",
              text: "Your page has been updated!",
              showConfirmButton: false,
              timer: 1500
            });
          })
          .catch(err => console.log(err));
      }
    },

    editSlide(slide) {
      this.editMode = true;
      this.form.fill(slide);
      this.editSlideId = slide.id;
    },

    deleteSlide(id) {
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
            axios.delete("/api/slides/" + id).then(() => {
              Swal.fire({
                type: "success",
                title: "Slide deleted!",
                text: "This page has been deleted!",
                showConfirmButton: false,
                timer: 1500
              });
              this.getSlides();
            });
          }
        })
        .catch(err => console.log(err));
    }
  },

  mounted() {
    this.getSlides();
  }
};
</script>
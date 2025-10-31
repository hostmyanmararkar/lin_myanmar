<template>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">All Categories</h3>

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
                  <th>Category Name</th>
                  <th>Post Type</th>
                  <th>Modify</th>
                </tr>
                <tr v-for="category in categories" v-bind:key="category.id">
                  <td>{{category.category_name}}</td>
                  <td>{{category.post_type}}</td>
                  <td>
                    <a
                      @click.prevent="editCategory(category)"
                      class="btn btn-primary btn-sm text-white mr-2"
                      data-toggle="modal"
                      data-target=".category-modal"
                      href="#"
                    >
                      <i class="fas fa-edit"></i>
                    </a>
                    <a
                      @click.prevent="deleteCategory(category.id)"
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
    <div
      class="modal fade category-modal"
      id="editCategory"
      tabindex="-1"
      role="dialog"
      aria-labelledby="editCategoryLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form @submit.prevent="categoryCreateEdit" @keydown="form.onKeydown($event)">
            <div class="modal-header">
              <h5
                class="modal-title"
                id="editCategoryLabel"
                v-html="this.editMode ? 'Edit Category' : 'Add Category'"
              ></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="category_name">Category Name</label>
                <input
                  required
                  v-model="form.category_name"
                  type="text"
                  name="category_name"
                  id="category_name"
                  class="form-control"
                  placeholder="Enter category name"
                  :class="{ 'is-invalid': form.errors.has('category_name') }"
                >
                <has-error :form="form" field="category_name"></has-error>
              </div>
              <div class="form-group">
                <label for="post_type">For Post Type</label>
                <input
                  required
                  readonly
                  v-model="form.post_type"
                  type="text"
                  name="post_type"
                  id="post_type"
                  class="form-control"
                  placeholder="Enter category post_type"
                  :class="{ 'is-invalid': form.errors.has('post_type') }"
                >
                <has-error :form="form" field="post_type"></has-error>
              </div>
            </div>
            <div class="modal-footer">
              <button
                :disabled="form.busy"
                type="submit"
                class="btn btn-primary float-right"
                v-html="this.editMode ? 'Update' : 'Add Category'"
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
      editCategoryId: "",
      categories: {},
      form: new Form({
        category_name: "",
        post_type: "News"
      })
    };
  },
  methods: {
    openModal() {
      this.form.reset();
      this.editMode = false;
      $(".category-modal").modal("show");
    },

    getCategories() {
      axios.get("/api/categories").then(({ data }) => (this.categories = data));
    },

    categoryCreateEdit() {
      if (this.editMode === false) {
        // Adding new category
        this.form.post("/api/categories").then(() => {
          $(".category-modal").modal("hide");
          Swal.fire({
            type: "success",
            title: "Category created!",
            text: "Your category has been created",
            showConfirmButton: false,
            timer: 1500
          });
          this.getCategories();
          this.form.reset();
        });
      } else {
        // Editing the existing category
        this.form.put("/api/categories/" + this.editCategoryId).then(() => {
          $(".category-modal").modal("hide");
          Swal.fire({
            type: "success",
            title: "Category updated!",
            text: "Your category has been updated!",
            showConfirmButton: false,
            timer: 1500
          });
          this.getCategories();
          this.form.reset();
        });
      }
    },

    editCategory(category) {
      this.editMode = true;
      this.form.fill(category);
      this.editCategoryId = category.id;
    },

    deleteCategory(id) {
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
            axios.delete("/api/categories/" + id).then(() => {
              Swal.fire({
                type: "success",
                title: "Category deleted!",
                text: "This category has been deleted!",
                showConfirmButton: false,
                timer: 1500
              });
              this.getCategories();
            });
          }
        })
        .catch(err => console.log(err));
    }
  },

  mounted() {
    this.getCategories();
  }
};
</script>
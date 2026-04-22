import { defineStore } from 'pinia'

export const useBlogStore = defineStore("blog", {
    state: () => ({
      blogsData: [],
      blogData: [],
      allBlogsData: [],
      latestBlogData: [],
      authorBlogsData: [],
     
    }),
    getters: {
      blogs: state => state.blogsData,
      blog: state => state.blogData,
      allBlogs: state => state.allBlogsData,
      latestBlogs: state => state.latestBlogData,
      authorBlogs: state => state.authorBlogsData,
      
      },
    actions: {
       async getBlog(page,limit,keyword) {
        const response = await axios.get(`blog?page=${page}&limit=${limit}&q=${keyword}`);
          this.blogsData= await response.data;
      },
      async editBlog(id) {
        const response = await axios.get(`blog/${id}/edit`);
          this.blogData= await response.data;
      },

      async deleteBlog(id) {
        await axios.delete(`blog/${id}`);
      },

      async getAllBlogs() {
        const response = await axios.get(`all-blogs`);
          this.allBlogsData= await response.data;
      },
      async getLatestBlogs() {
        const response = await axios.get(`api/latest-blogs`);
          this.latestBlogData= await response.data;
      },
        async getAuthorBlogs(username) {
          const response = await axios.get(`api/author/${username}/blogs`);
            this.authorBlogsData= await response.data;
        }

    }
  });
  
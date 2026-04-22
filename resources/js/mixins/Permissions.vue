<script>

  export default {

    methods: {      
      can(permissionName) {	 
        return authPermissions.toString().indexOf(permissionName) !== -1;
        
      },
    },
  };
</script>
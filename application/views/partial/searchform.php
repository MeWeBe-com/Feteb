

<div class="card mb-3">
  <div class="card-body">
    <form action="<?php echo base_url();?>search" class=" " method="post">
      <div class="row no-gutters ">
     
        <div class="col-lg-6 col-md-6 col-sm-6 col-12 form-group pr-0 pr-lg-1 search-form-first pl-md-0 pr-md-2 pl-sm-0 pr-sm-2  mb-2 mb-lg-0 mb-md-0">
          <input type="text" value="<?php if(!empty($keyword)){ echo $keyword; } ?>" name="keyword" placeholder="Search" class="form-control">
        </div>
        <div class="col-lg-4 col-md-4 col-sm-3 col-9 pl-0 pl-lg-1 pr-1 form-group mb-0">
          <input type="text" value="" placeholder="Location" class="form-control">
        </div>
        <div class="col-lg-2 col-md-2 col-sm-3 col-3 pl-1 pr-0 form-group mb-0">
          <input type="Submit" value="Search"  class="form-control btn btn-primary">
        </div>
      </div>
    </form>
  </div>
</div>
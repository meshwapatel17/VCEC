     <div class="card" style="    width: -webkit-fill-available;
                        padding: 15px;">
                        <h3 class="mt-2" ><b style="">About Us</b></h3>

                    <form method="post" id="home_about" enctype="multipart/form-data"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                              <fieldset>
                               <input type="hidden" name="id" value="{{$home_aboutus->id ?? ''}}"/>
                         <div class="row">
                               <div class="col-sm-12">
                                 <div class="mb-3">
                              <label for="">Banner</label>
                                  @if(($plan) == !null)
                              @if(($plan->package) === "Premium")
                              <input class="form-control form-control-sm " name="banner" type="file" placeholder="Text . . ." style="height:45px;line-height:35px;"/>
                              @else 
                                  <div  class="btn_lock4">
                          
                <a href="javascript:void(0);">  
                <span> <input class="form-control form-control-sm" type="text" name="banner"  disabled readonly  placeholder="Choose Image"  style="height:45px;line-height:35px;">
                <img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>
                
                </div>
                              @endif
                              @else
                              <div  class="btn_lock4">
                  <a href="javascript:void(0);">  
                <span> <input class="form-control form-control-sm" type="text" name="banner"  disabled readonly  placeholder="Choose Image"  style="height:45px;line-height:35px;">
                <img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>
                
                </div>
                              
                              @endif
                          </div>
                          </div>
                          </div>
                        <div class="row">
                        <div class="col-sm-6">
                        <div class="mb-3">
                        <label for="">About Us Heading </label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->heading ?? ''}}" name="heading" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        <div class="col-sm-6">
                        <div class="mb-3">
                        <label for="">About Us Description</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->description ?? ''}}" name="description" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        </div>
                        
                        
                        <div class="row">
                        <div class="col-sm-4">
                        <div class="mb-3">
                        <label for="">About Us Point 1</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->point1 ?? ''}}" name="point1" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        <div class="col-sm-4">
                        <div class="mb-3">
                        <label for="">About Us Point 2</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->point2 ?? ''}}" name="point2" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        <div class="col-sm-4">
                        <div class="mb-3">
                        <label for="">About Us Point 3</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->point3 ?? ''}}" name="point3" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        </div>
                        
                        
                        <div class="flex" style="gap:5px;">
                        <button type="submit" class="btn btn-primary" id="btn_about">Publish</button>
                        <a href="https://partner.digitalclassworld.com/{{$url_slug}}"  class="btn btn-primary">Preview</a>
                        </div>

                          
                        
                         
                        </fieldset>
                    </form>
              
              </div>
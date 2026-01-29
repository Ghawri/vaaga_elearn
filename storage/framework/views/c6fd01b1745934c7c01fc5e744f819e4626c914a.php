<?php $__env->startSection('title'); ?>
<title><?php echo e($blog->meta_title ? $blog->meta_title :$blog->title); ?> | <?php echo e(env('APP_NAME')); ?></title>

<meta name="description" content="<?php echo e($blog->meta_description); ?>">
<meta name="keywords" content="<?php echo e($blog->meta_keywords); ?>">

<meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="<?php echo e($blog->title); ?> | <?php echo e(env('APP_NAME')); ?>" />
    <meta property="og:description" content="<?php echo e($blog->meta_description); ?>" />
    <meta property="og:url" content="<?php echo e(URL::to('/blog')); ?>/<?php echo e($blog->slug); ?>" />
    <meta property="og:site_name" content="VaaGa Academy | Online Learning Platforms For School Students" />
    <meta property="article:published_time" content="<?php echo e(date('Y-m-d H:i:s',strtotime('0 days',strtotime($blog->created_at)))); ?>" />
    <meta property="article:modified_time" content="<?php echo e(date('Y-m-d H:i:s',strtotime('0 days',strtotime($blog->updated_at)))); ?>" />
    <meta property="og:image" content="<?php echo e(asset('storage/uploads/'.$blog->image)); ?>" />
   
   <meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="<?php echo e(env('TWITTER_HANDLE')); ?>" />
<meta name="twitter:title" content="<?php echo e($blog->title); ?>" />
<meta name="twitter:description" content="<?php echo e($blog->meta_description); ?>" />
<meta name="twitter:image" content="<?php echo e(asset('storage/uploads/'.$blog->image)); ?>" /> 
<link rel="canonical" href="<?php echo e(URL::to('/blog')); ?>/<?php echo e($blog->slug); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<?php $__env->stopSection(); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?php echo e(URL::to('/blog')); ?>/<?php echo e($blog->slug); ?>"
  },
  "headline": "<?php echo e($blog->title); ?>",
  "image": "<?php echo e(asset('storage/uploads/'.$blog->image)); ?>",  
  "author": {
    "@type": "Blog",
    "name": "Author", 
    "url": "<?php echo e(URL::to('/blog')); ?>/<?php echo e($blog->slug); ?>"
  },  
  "publisher": {
    "@type": "article",
    "name": "Admin",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo e(URL::to('/blog')); ?>/<?php echo e($blog->slug); ?>"
    }
  },
  "datePublished": "<?php echo e(date('Y-m-d',strtotime('0 days',strtotime($blog->created_at)))); ?>",
  "dateModified": "<?php echo e(date('Y-m-d',strtotime('0 days',strtotime($blog->updated_at)))); ?>"
}
</script>
<?php $__env->startSection('page_css'); ?>
    <style>
 .avatar-sm {
    height: 2.6875rem;
     width: auto; 
}
iframe >footer{
    display:none !important;
}


    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


  
<section id="blog-item" class="py-6" style="background-color:#f9f9f9 !important">
        <div class="container" style="padding-top: 60px;">
             <div class="row">
                <div class="col-md-9">
                    <div class="card shadow-lg">
                                   <div class="card-body">
                                       
                                 <figure class="figure lightbox-gallery">
                                         <img alt="<?php echo e($blog->title); ?>" src="<?php echo e(asset('storage/uploads/' . $blog->image)); ?>" class="img-fluid shadow rounded">
                                  
                                </figure>

                            <h2><?php echo e($blog->title); ?></h2>
                                <div class="row d-flex w-100 justify-content-between">
                             
                                  <?php if($blog->user_id): ?>
                                <div class="col-md-4"><img class="" style="height: 50px;border-radius: 50%;width: 50px;" src="<?php echo e(asset('storage/' . $blog->user->avatar_location)); ?>" title="" alt="">
                                    <?php echo e($blog->user->first_name); ?> <?php echo e($blog->user->middle_name); ?> <?php echo e($blog->user->last_name); ?> </div>
                                <?php endif; ?>
                                
                                 <!--<div class="col-md-2 pt-2"><i class="fa fa-calendar"></i> <?php echo e($blog->created_at->format('d M Y')); ?></div>-->
                               
                                <!--<span class="d-inline"><i class="fa fa-tag"></i> <?php echo e(ucwords($blog->category->name)); ?></span>-->
                                <div class="justify-content-md-end d-flex pt-2">
                                    
                                     <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" role="button" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>"><i class="bi-facebook"></i> </a>
                                     <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" href="https://twitter.com/intent/tweet?text=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>" role="button"><i class="bi-twitter"></i> </a>
                                     <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" href="https://api.whatsapp.com/send?text=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>" role="button"><i class="bi bi-whatsapp"></i> </a>
                                     <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>" role="button"><i class="bi-linkedin"></i></a>
                                    
                                </div>
                                </div>
                          
                            <br>
                            <?php echo $blog->content; ?>

                            
                            
                                       </div>
                                       </div>
                     <!--                   <article class="card card-body">-->
                       
                     <!--   <div class="">-->
                     <!--      <div class="row align-items-center">-->
                     <!--         <div class="col-md-6">-->
                     <!--            <div class="media align-items-center">-->
                     <!--                 <?php if($blog->user_id): ?>-->
                     <!--               <img class="avatar rounded-circle" src="<?php echo e(asset('storage/' . $blog->user->avatar_location)); ?>" title="<?php echo e($blog->user->first_name); ?> <?php echo e($blog->user->middle_name); ?> <?php echo e($blog->user->last_name); ?>" alt="<?php echo e($blog->user->first_name); ?> <?php echo e($blog->user->middle_name); ?> <?php echo e($blog->user->last_name); ?>">-->
                     <!--               <div class="media-body ps-3">-->
                     <!--                  <h6 class="mb-1"><?php echo e($blog->user->first_name); ?> <?php echo e($blog->user->middle_name); ?> <?php echo e($blog->user->last_name); ?></h6>-->
                     <!--               </div>-->
                     <!--               <?php endif; ?>-->
                     <!--            </div>-->
                     <!--         </div>-->
                     <!--         <div class="col-md-6">-->
                     <!--            <div class="nav justify-content-end">-->
                     <!--                <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" role="button" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>"><i class="bi-facebook"></i> </a>-->
                     <!--                <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" href="https://twitter.com/intent/tweet?text=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>" role="button"><i class="bi-twitter"></i> </a>-->
                     <!--                <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" href="https://api.whatsapp.com/send?text=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>" role="button"><i class="bi bi-whatsapp"></i> </a>-->
                     <!--                <a class="icon icon-sm rounded-circle text-white bg-primary ms-2" target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo e(route('blogs.index',['slug'=> $blog->slug.'-'.$blog->id])); ?>" role="button"><i class="bi-linkedin"></i></a></div>-->
                     <!--         </div>-->
                     <!--      </div>-->
                     <!--   </div>-->
                     <!--</article>-->
                                       <br><br>
                                        <div id="disqus_thread"></div>
                    </div>
                      <div class="col-md-3">
                          
                          <div class="card mb-4">
                           <div class="card-header">
                              <h5 class="mb-0">Search</h5>
                           </div>
                           <div class="card-body text-center">
                              <form action="https://vaagaacademy.com/blog">
                                 <div class="d-flex flex-row">
                                     <input type="text" value="<?php echo e(request('k')); ?>" name="k" class="form-control me-md-2" placeholder="Search"> 
                                     <button class="btn btn-primary flex-shrink-0" type="submit">
                                         <i class="bi bi-search"></i>
                                     </button>
                                 </div>
                              </form>
                           </div>
                        </div>
                    
                    
                    
                  <div class="card">
                                <div class="card-header bg-transparent p-3">
                                    <span class="h5 m-0">Categories</span>
                                </div>
                                <div class="list-group list-group-flush">
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('blogs.category',['category'=>$cat->slug])); ?>" class="list-group-item list-group-item-action d-flex justify-content-between py-3">
                                        <div>
                                            <span><?php echo e($cat->name); ?></span>
                                        </div>
                                        <div>
                                            <i class="bi bi-chevron-right"></i>
                                        </div>
                                    </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                   
                                </div>
                            </div>
                            
                            
                            
                    </div>
                    </div>
            
             
            </div>
            
            
            </section>

   


<?php $__env->stopSection(); ?>

<?php $__env->startSection('page_js'); ?>

    
<script>
    /**
    *  RECOMMENDED CONFIGURATION VARIABLES: EDIT AND UNCOMMENT THE SECTION BELOW TO INSERT DYNAMIC VALUES FROM YOUR PLATFORM OR CMS.
    *  LEARN WHY DEFINING THESE VARIABLES IS IMPORTANT: https://disqus.com/admin/universalcode/#configuration-variables    */
   
    var disqus_config = function () {
    this.page.url = PAGE_URL;  // Replace PAGE_URL with your page's canonical URL variable
    this.page.identifier = <?php echo e($blog->id); ?>; // Replace PAGE_IDENTIFIER with your page's unique identifier variable
    };
  
    (function() { // DON'T EDIT BELOW THIS LINE
    var d = document, s = d.createElement('script');
    s.src = 'https://dsvcvfb.disqus.com/embed.js'; 
    s.setAttribute('data-timestamp', +new Date());
    (d.head || d.body).appendChild(s);
    })();
</script>
<noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments powered by Disqus.</a></noscript>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
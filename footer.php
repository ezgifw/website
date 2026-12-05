Skip to main contentSkip to toolbar
About WordPress
Framework Homeownership
66 updates available
⌘KOpen command palette
55 Comments in moderation
New
WP Engine Quick Links
Asset CleanUp
SEO11 notification
WPCode
UpdraftPlus
Howdy, ezgi@frameworkhomeownership.org
Help
Edit Themes
Editing Custom (active)
File: footer.php
Select theme to edit: 
Custom
 

Theme Files
Stylesheet
(style.css)
Theme Functions
(functions.php)
cssfolder
jsfolder
webpack.mix.js
composer.json
functionsfolder
mix-manifest.json
package-lock.json
package.json
404 Template
(404.php)
Terms and Privacy Page Template
(Terms-&-Conditions.php)
Archives
(archive.php)
Category Template
(category.php)
classesfolder
Comments
(comments.php)
componentsfolder
Theme Footer
(footer.php)
header-home.php
Theme Header
(header.php)
Main Index Template
(index.php)
Blog Landing Page Template
(page-blog-landing.php)
Careers Page Template
(page-careers.php)
Home Page Template
(page-home.php)
News Landing Page Template
(page-news-landing.php)
POH Page Template
(page-poh.php)
Single Page
(page.php)
partialsfolder
post-typefolder
Search Results
(search.php)
Search Form
(searchform.php)
Sidebar
(sidebar.php)
single-authors.php
single-home-repair-funds.php
single-press_release.php
Single Post
(single.php)
Tag Template
(tag.php)
scssfolder
fontsfolder
imagesfolder
Selected file content:
123
          </div>
124
        <?php endif; ?>  
125
      </div>
126
    </div>
127
  </footer>
128
​
129
<?php else : ?>
130
​
131
  <footer class="main-footer">
132
    <?php if ($footerDisplay == 'b2b') : ?>
133
      <div class="container">
134
        <div class="footer-content">
135
          <div class="footer-content__col">
136
            <h4><?= the_field('download_title',  'option'); ?></h4>
137
            <p><?= the_field('download-description',  'option'); ?></p>
138
            <?php $downloadLabel = get_field( "download_label", 'option' ); 
139
            $downloadLabelLink = get_field( "download_label_link",'option' ); 
140
            if( $downloadLabel && $downloadLabelLink ) {  ?>
141
            <div class="footer-content__buttons">
142
              <a href="<?php echo esc_url( $downloadLabelLink ); ?>" target="_blank" class="button btn--blue download-btn">
143
                  <?php echo esc_html( $downloadLabel ); ?>
144
              </a>
145
            </div>
146
            <?php } ?> 
147
          </div>
148
          <div id="footer-form" class="footer-content__col">
149
            <h4><?= the_field('keepup-title',  'option'); ?></h4>
150
            <p><?= the_field('keepup-description',  'option'); ?></p><?php
151
      
152
            if (isset($_GET['thanks'])) { ?>
153
              <span class="footer-form__thanks">Thank you for signing up</span><?php
154
            } else { ?>

Documentation: 
Function Name…
 
 


Custom ThemeVersion 7.1.5

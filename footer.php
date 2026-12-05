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
155
              <?php /* <form action="<?php echo $_SERVER['PHP_SELF']; ?>" class="footer-content__form needs-validation" method="POST" novalidate>
156
                <!-- Sets "Keep" checkbox to TRUE -->
157
                <input id="00N0V000008oRYf" name="00N0V000008oRYf" type="hidden" value="1" />
158
      
159
                <!-- Sets "Keep Newsletter" checkbox to TRUE --><input id="00N0V000009Uvxb" name="00N0V000009Uvxb" type="hidden" value="1" />
160
                <input type=hidden name="oid" value="00Dd0000000g7HX">
161
      
162
                <!-- EDIT TO DESIRED RETURN URL -->
163
                <!-- <input type=hidden name="retURL" value="<https://www.keephome.com"> -->
164
                <input type=hidden name="retURL" value="<?= get_current_url() ?>?thanks=true">
165
      
166
                <!-- CHECKS THE "KEEP" BOX IN SALESFORCE -->
167
                <!-- <input id="00N0V000008oRYf" name="00N0V000008oRYf" type="checkbox" type="hidden" value="1" hidden checked /> -->
168
      
169
                <!-- hard-coding this one in -->
170
                <input type="hidden" value="Footer" id="00N0V000009V0AG" maxlength="255" name="00N0V000009V0AG" />
171
      
172
                <!-- SETS RECORD TYPE TO "CUSTOMER" -->
173
                <input type=hidden name="recordType" id="recordType" value="012d0000001clV1">
174
      
175
                <!-- USER FIELDS. XVERIFY_EMAIL CLASS NEEDED IN EMAIL FOR XVERIFY -->
176
                <!-- <input aria-label="Enter your email to join the newsletter" placeholder="Enter Email" id="email" class="xverify_email" required maxlength="80" name="email" size="20" type="text" /> -->
177
                <div class="input--email">
178
                  <label class="footer-form__label" for="email">Email</label>
179
                  <input aria-label="email" class="footer-form__input xverify_email" placeholder="Email" id="email" required maxlength="80" name="email" size="20" type="text" />
180
                  <div class="invalid-feedback">
181
                    Email is required
182
                  </div>
183
                </div>
184
      
185
                <button type="submit" class="input-btn" title="submit"><?= get_component('components', 'svg',['icon' => 'angle-right', 'title' => '', 'height' => 18, 'width' => 15, 'viewbox' => '0 0 15 18']) ?></button>
186
              <form> */ ?>
Documentation: 
Function Name…
 
 


Custom ThemeVersion 7.1.5

# Pegasus-popup
 
## Usage
How to use in your WordPress site<br>
`[popup] image content goes here [/popup]`<br>
Shortcode Attributes: http://pegasustheme.com/pegasus-popup/


## Site-wide popup (Popup Settings page)
Manage one site-wide popup from the WordPress admin, with no code:
- Pegasus theme: **Pegasus Plugins Suite > Popup Settings**. Other themes: **Popup > Popup Settings**.
- URL: `/wp-admin/admin.php?page=pegasus_popup_options`
- Needs CMB2 (bundled with the Pegasus theme, or install the free CMB2 plugin on other themes).

Fields: enable/disable, show on (homepage only or every page), hide after closing (days), light/dark style, logo, Heading 1 and Heading 2 (each H1/H2/H3), paragraph (WYSIWYG), optional button (text, link, new tab), and optional coupon label and code with a "Copy code" button.

Settings are stored in the `pegasus_popup_options` option. The popup uses a native `<dialog>` (Esc and the close button close it, focus stays inside). Its CSS and JS (`css/pegasus-popup-modal.css`, `js/pegasus-popup-modal.js`) only load when the popup is shown.

Restyle it from a theme by overriding these custom properties on `.pegasus-popup-modal`: `--pegasus-popup-bg`, `--pegasus-popup-text`, `--pegasus-popup-accent`, `--pegasus-popup-accent-text`, `--pegasus-popup-border`, `--pegasus-popup-radius`, `--pegasus-popup-max-width`, `--pegasus-popup-logo-width`.

Filters: `pegasus_popup_should_display`, `pegasus_popup_delay` (ms, default 800), `pegasus_popup_logo_alt`, `pegasus_popup_dialog_label`, `pegasus_popup_settings_parent_slug`.

## Installation
How to install to your WordPress site

### Simple Instructions 
Go to [Github](https://github.com/Visionquest-Development/pegasus-popup "Github") and click "Clone or download" and make sure it says "Clone with HTTPS" at the top and click "Download Zip" and save it to a folder on your PC. Then, go to WordPress Back-end and go to Plugins -> Add New and then click on "Upload Plugin" and upload the zip file you downloaded from Github.

### Advanced Setup 
#### 1.) Upload via FTP/WordPress Admin<br>
Download zip file from [here](https://github.com/Visionquest-Development/pegasus-popup/archive/master.zip "Github") and on extraction make sure the folder name you extract to is saved as pegasus-popup instead of pegasus-popup-master
Then upload to you server using an FTP program or Use the WordPress Plugin Upload feature in the WordPress Admin.<br>
#### 2.) In the terminal:
###### For https connection use:
`git clone https://github.com/Visionquest-Development/pegasus-popup.git pegasus-popup`

###### For SSH implementation use this command and make sure you have the SSH key setup on both your terminal and github account. You will need to use your passkey for each update.
`git clone git@github.com:Visionquest-Development/pegasus-popup.git pegasus-popup`



## How to update
### Simple Instructions
Use the WordPress Admin or your favorite FTP program to delete the old plugin from the plugins folder. Then follow the Installation instructions again from above.

### Advanced Setup 
If you used the Advanced Setup, all you need to do is `cd /path/where/plugin/exists` && `git pull`.


## How to contribute
If you plan on helping make this plugin better then please follow our guidelines for contributions. We recommend you use a terminal and git clone our repository by using the Advanced Installation Instructions from above. Then, use `git checkout -b new-branch-name` to create your own branch, and rename it to whatever you want by replacing `new-branch-name`. Make your changes and then add and commit them to your branch. Make sure to use `git push -u origin new-branch-name` with the new name when you get done committing your changes to set the upstream for your branch. Then, login to github.com and go to the repo you updated with your new branch and submit a Pull Request. We will review Pull Requests and accept them if it fits with our guidelines and current setup.





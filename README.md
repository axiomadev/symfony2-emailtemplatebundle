Axioma Email Template Bundle
======================

The Bundle adds fully functional email templates with custom variables.

Features
-------------

    - Adds fully functional section to the SonataAdmin
    - ...............


Installation
-------------
    1. Download EmailTemplateBundle using composer
    2. Enable the Bundle
    3. Install assets
    4. Update database schema
    5. (Optionally) Change group and label for sonata dashboard
    6. (Optionally) Change i18n form type


    - Add line to the block "require":
        "axioma/email-template-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/email-template-bundle":{ "type":"git", "url":"http://lab.axioma.lv/symfony2/emailtemplatebundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\EmailTemplateBundle\EmailTemplateBundle(),"

    - Install new assets:
        php app/console assets:install web --symlink

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Add 2 parameters to your services.yml:
        axioma.email_template.admin.group: 'Email'
        axioma.email_template.admin.label: 'Email templates'

    - Add 1 parameter to your services.yml
        axioma.email_template.admin.i18n_form_type: 'a2lix_translations_gedmo'


Usage of variables
-------------
    Variables are stored as serialized array in property "variables".
    They are displayed as %var1%, %var2% after "content" field in a form.


Fixtures
-------------
    Example for testing purposes available here: http://lab.axioma.lv/symfony2/emailtemplatebundle/wikis/fixtures
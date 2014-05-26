Axioma Email Template Bundle
======================

The Bundle adds fully functional email templates with custom variables.

Features
-------------

- Adds fully functional section to the SonataAdmin

Preview
-------------
![EmailTemplateBundle](http://i.imgur.com/HmMme65.png)

Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download EmailTemplateBundle via composer
4. Enable the Bundle
5. Install assets
6. Update your database schema
7. (Optionally) Change group for sonata dashboard
8. (Optionally) Change label for sonata dashboard

***

#### 1. Add line to the block "require":

```yaml
"axioma/email-template-bundle": "dev-master"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/email-template-bundle
```

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\EmailTemplateBundle\EmailTemplateBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:publish web --symlink
```

#### 6.Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 7. (Optionally) Add parameter to your services.yml

```yaml
axioma.email_template.admin.group: 'Content'
```

#### 8. (Optionally) Add parameter to your services.yml

```yaml
axioma.email_template.admin.label: 'Email templates'
```
<?php

namespace Axioma\EmailTemplateBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Route\RouteCollection;

/**
 * Email templates admin
 */
class EmailTemplateAdmin extends Admin
{
    protected $baseRouteName = 'email_template';
    protected $baseRoutePattern = 'email_template';
    protected $classnameLabel = 'email_template';

    /**
     * Is debug mode enabled
     *
     * @return bool
     */
    protected function isDebugMode()
    {
        return $this->getConfigurationPool()
            ->getContainer()
            ->getParameter('kernel.debug');
    }

    /**
     * Get administer icon
     *
     * @return string
     */
    public function getIcon()
    {
        return 'bundles/emailtemplate/icons/email.png';
    }

    /**
     * {@inheritDoc}
     */
    public function getBatchActions()
    {
        return array();
    }

    /**
     * {@inheritDoc}
     */
    protected function configureDatagridFilters(DatagridMapper $mapper)
    {
        $mapper
            ->add('keyword')
            ->add('description')
            ->add('subject')
        ;
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('keyword')
            ->add('description')
            ->add('subject')
            ->add('_action', '_action', array(
                'actions' => array(
                    'edit' => array()
                )
            ))
        ;
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $emailTemplate = $this->getSubject();

        $help = '';
        $variables = unserialize($emailTemplate->getVariables());
        if($variables)
        {
            $help = '<b>' . $this->translator->trans('Available variables') . '</b>:<br />%' . implode('%<br />%', $variables) . '%';
        }

        $formMapper
            ->add('keyword', null, array(
                'disabled' => $this->isDebugMode() ? false : true,
            ))
            ->add('description', null, array(
                'disabled' => $this->isDebugMode() ? false : true,
            ))
            ->add('subject', 'i18n')
            ->add('content', 'i18n', array(
                'type' => 'textarea',
				'required' => false,
                'options' => array(
                    'attr' => array('class' => 'tinymce')
                )))
            ->setHelps(array(
                    'subject' => $help,
                    'content' => $help
                ))
        ;
    }

    /**
     * {@inheritDoc}
     */
    public function configureRoutes(RouteCollection $route)
    {
        $route->remove('delete');

        if (!$this->isDebugMode()) {
            $route->remove('create');
        }
    }
}
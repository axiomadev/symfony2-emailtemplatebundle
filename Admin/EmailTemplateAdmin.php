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
            ->add('keyword', null, array('label' => 'Ключевое слово'))
            ->add('title', null, array('label' => 'Название'))
            ->add('subject', null, array('label' => 'Тема письма'))
        ;
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('keyword', null, array('label' => 'Ключевое слово'))
            ->add('title', null, array('label' => 'Название'))
            ->add('subject', null, array('label' => 'Тема письма'))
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
                'label' => 'Ключевое слово',
                'disabled' => $this->isDebugMode() ? false : true,
            ))
            ->add('title', null, array(
                'disabled' => $this->isDebugMode() ? false : true,
                'label' => 'Название'
            ))
            ->add('subject', null, array('label' => 'Тема письма'))
            ->add('content', 'textarea', array(
                'attr' => array('class' => 'tinymce'),
                'label' => 'Текст'
            ))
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
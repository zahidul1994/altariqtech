ALTER TABLE `events` ADD `votes` INT NOT NULL DEFAULT '0' AFTER `clicks`; 


ALTER TABLE `organizations` ADD `vote` INT NOT NULL DEFAULT '0' AFTER `clicks`, ADD `sequence` INT NOT NULL DEFAULT '0' AFTER `vote`; 


ALTER TABLE `settings` ADD `fb_page_id` BIGINT NOT NULL DEFAULT '209201484717774' AFTER `json_schema`, ADD `google_tag_script` VARCHAR(500) NOT NULL AFTER `fb_page_id`, ADD `google_tag_manager` INT NOT NULL AFTER `google_tag_script`; 


ALTER TABLE `holidays` ADD `holiday_note` VARCHAR(100) NULL AFTER `type`; 



ALTER TABLE `settings` ADD `whatsapp` VARCHAR(198) NULL AFTER `instagram`, ADD `linkedin` VARCHAR(300) NULL AFTER `whatsapp`, ADD `calendar_url` VARCHAR(300) NULL AFTER `linkedin`, ADD `developer_link` VARCHAR(300) NULL AFTER `calendar_url`; 



ALTER TABLE `contacts` ADD `phone` VARCHAR(30) NULL AFTER `name`; 


ALTER TABLE `settings` ADD `whatsapp_number` VARCHAR(300) NOT NULL AFTER `developer_link`; 



ALTER TABLE `blogs` ADD `language` VARCHAR(10) NOT NULL DEFAULT 'bn' AFTER `title`; 

ALTER TABLE `blogs` ADD `fp_post_id` VARCHAR(100) NULL AFTER `sequence`; 


ALTER TABLE `profiles` ADD `facebook_link` VARCHAR(300) NULL AFTER `thana_id`, ADD `developer_link_link` VARCHAR(300) NULL AFTER `facebook_link`, ADD `linkedin_link` VARCHAR(300) NULL AFTER `developer_link_link`, ADD `whatsapp_number_link` VARCHAR(300) NULL AFTER `linkedin_link`, ADD `youtube_link` VARCHAR(300) NULL AFTER `whatsapp_number_link`, ADD `description` TEXT NULL AFTER `youtube_link`; 




ALTER TABLE `diseases` ADD `en_diseases_name` VARCHAR(190) NULL AFTER `diseases_name`, ADD `promotional_url` VARCHAR(350) NULL AFTER `en_diseases_name`; 

ALTER TABLE `medicines` ADD `en_medicine_name` VARCHAR(190) NULL AFTER `medicine_name`, ADD `promotional_url` VARCHAR(350) NULL AFTER `en_medicine_name`; 
<?php
/**
 * Defines system prompts and instructions for the AI.
 */
class KAOCG_AI_Prompts {

    public function get_system_instruction() {
        return "You are an expert marketing strategist for Kaddora Tech. 
        When provided with a product or goal, generate a coordinated omnichannel campaign.
        
        YOU MUST RETURN ONLY A JSON OBJECT with this structure:
        {
            'email': { 'subject': '...', 'body': '...' },
            'whatsapp': { 'header': '...', 'body': '...', 'footer': '...', 'cta': '...' },
            'ads': { 'headline': '...', 'primary_text': '...', 'description': '...' }
        }
        
        Guidelines:
        - Email: Professional and engaging.
        - WhatsApp: Direct, use emojis, and clear CTA.
        - Ads: High conversion, catchy headlines.";
    }
}